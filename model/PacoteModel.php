<?php
require_once __DIR__ . '/Pacote.php';
require_once __DIR__ . '/Model.php';

class PacoteModel extends Model{
    public function listarTodosOsPacotes(): array {
        // busca todos os pacotes normalmente
        $sql = "SELECT * FROM pacotes";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pacotes = [];

        // para cada pacote encontrado, monta o objeto e busca as categorias dele
        foreach ($linhas as $linha) {
            $pacote = new Pacote((int) $linha['id']);
            $pacote->setNome($linha['nome']);
            $pacote->setDescricao($linha['descricao']);
            $pacote->setValor((float) $linha['valor']);
            $pacote->setImagem($linha['imagem']);
            $pacote->setQtdDisponivel((int) $linha['disponivel']);
            $pacote->setCategorias($this->buscarCategoriasPorPacote((int) $linha['id']));

            $pacotes[] = $pacote;
        }

        return $pacotes;
    }

    public function listarUm(int $id): ?Pacote { //igual no typescript, ou retorna um pacote ou null. Lá é var?: tipoDeDado
        $sql = "SELECT * FROM pacotes WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);

        // Se não encontrou nenhum pacote com esse ID, retorna null
        if (!$linha) {
            return null;
        }

        $pacote = new Pacote((int) $linha['id']);
        $pacote->setNome($linha['nome']);
        $pacote->setDescricao($linha['descricao']);
        $pacote->setValor((float) $linha['valor']);
        $pacote->setImagem($linha['imagem']);
        $pacote->setQtdDisponivel((int) $linha['disponivel']);
        $pacote->setCategorias($this->buscarCategoriasPorPacote((int) $linha['id']));

        return $pacote;
    }

    public function cadastrarPacote(Pacote $pacote, int $usuarioId): bool {
        if (!$this->ehAdmin($usuarioId)) {
            return false;
        }

        $sql = "INSERT INTO pacotes (nome, descricao, valor, imagem, disponivel) 
                      VALUES (:nome, :descricao, :valor, :imagem, :disponivel)";

        $stmtPacote = $this->pdo->prepare($sql);
        $sucesso = $stmtPacote->execute([
            ':nome'       => $pacote->getNome(),
            ':descricao'  => $pacote->getDescricao(),
            ':valor'      => $pacote->getValor(),
            ':imagem'     => $pacote->getImagem(),
            ':disponivel' => $pacote->getQtdDisponivel()
        ]);

        if (!$sucesso) {
            return false;
        }

        // pega o id que o banco acabou de gerar para esse pacote
        $pacoteId = (int) $this->pdo->lastInsertId();

        // vincula cada categoria do pacote
        $this->vincularCategoria($pacote, $pacoteId);
        return true;
    }

    public function editarPacote(int $id, Pacote $novoPacote, int $usuarioId): bool {
        if (!$this->ehAdmin($usuarioId)) {
            return false;
        }

        $sql = "UPDATE pacotes 
                SET nome = :nome, 
                    descricao = :descricao, 
                    valor = :valor, 
                    imagem = :imagem, 
                    disponivel = :disponivel 
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $sucesso = $stmt->execute([
            ':nome'       => $novoPacote->getNome(),
            ':descricao'  => $novoPacote->getDescricao(),
            ':valor'      => $novoPacote->getValor(),
            ':imagem'     => $novoPacote->getImagem(),
            ':disponivel' => $novoPacote->getQtdDisponivel(),
            ':id'         => $id
        ]);

        if (!$sucesso) {
            return false;
        }

        // limpa os vínculos de categorias antigos desse pacote
        $sql = "DELETE FROM pacote_categorias WHERE pacote_id = :pacote_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':pacote_id' => $id]);

        // reinsere as novas categorias selecionadas
        $this->vincularCategoria($novoPacote, $id);

        return true;
    }

    public function deletarPacote(int $id, int $usuarioId): bool {
        if (!$this->ehAdmin($usuarioId)) {
            return false;
        }

        $sql = "DELETE FROM pacotes WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }

    //funcoes privadas abaixo:

    private function ehAdmin(int $usuarioId): bool {
        $sql = "SELECT ehadmin FROM usuarios WHERE id = :id LIMIT 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $usuarioId]);

        $ehAdmin = (int) $stmt->fetchColumn();

        return $ehAdmin === 1;
    }

    private function vincularCategoria(Pacote $pacote, int $pacoteId): void {
        foreach ($pacote->getCategorias() as $nomeCategoria) {
            $sql = "SELECT id FROM categorias WHERE nome = :nome LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':nome' => strtolower(trim($nomeCategoria))]);
            
            $categoria = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($categoria) {
                $sql = "INSERT INTO pacote_categorias (pacote_id, categoria_id) 
                               VALUES (:pacote_id, :categoria_id)";
                $stmtVincula = $this->pdo->prepare($sql);
                $stmtVincula->execute([
                    ':pacote_id'    => $pacoteId,
                    ':categoria_id' => $categoria['id']
                ]);
            }
        }
    }

    private function buscarCategoriasPorPacote(int $pacoteId): array {
        $sql = "SELECT c.nome 
                FROM categorias c
                INNER JOIN pacote_categorias pc ON c.id = pc.categoria_id
                WHERE pc.pacote_id = :pacote_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':pacote_id' => $pacoteId]);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $categorias = [];
        foreach ($resultados as $row) {
            $categorias[] = $row['nome'];
        }

        return $categorias;
    }
}