<?php

class PacoteModel extends Model
{
    public function listarCategorias(): array
    {
        $sql = "SELECT id, nome FROM categorias ORDER BY nome ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorCategoria($categoria = null)
    {
        if (!$categoria || $categoria === 'todos') {
            return $this->listarTodosOsPacotes();
        }

        $sql = "SELECT p.* FROM pacotes p
                INNER JOIN pacote_categorias pc ON pc.pacote_id = p.id
                INNER JOIN categorias c ON c.id = pc.categoria_id
                WHERE c.nome = :categoria
                ORDER BY p.id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['categoria' => $categoria]);
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pacotes = [];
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

    public function listarTodosOsPacotes(): array {
        $sql = "SELECT * FROM pacotes";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $pacotes = [];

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

    public function listarUm(int $id)
    {
        $sql = "SELECT * FROM pacotes WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);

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

        $pacoteId = (int) $this->pdo->lastInsertId();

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

        $sql = "DELETE FROM pacote_categorias WHERE pacote_id = :pacote_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':pacote_id' => $id]);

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


    private function ehAdmin(int $usuarioId): bool {
        $sql = "SELECT ehadmin FROM usuarios WHERE id = :id LIMIT 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $usuarioId]);

        $ehAdmin = (int) $stmt->fetchColumn();

        return $ehAdmin === 1;
    }

    private function vincularCategoria(Pacote $pacote, int $pacoteId): void {
        foreach ($pacote->getCategorias() as $itemCategoria) {
            $categoriaId = null;

            if (is_numeric($itemCategoria)) {
                $sql = "SELECT id FROM categorias WHERE id = :id LIMIT 1";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':id' => (int) $itemCategoria]);
                $categoria = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($categoria) {
                    $categoriaId = (int) $categoria['id'];
                }
            } else {
                $sql = "SELECT id FROM categorias WHERE nome = :nome LIMIT 1";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':nome' => strtolower(trim((string) $itemCategoria))]);
                $categoria = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($categoria) {
                    $categoriaId = (int) $categoria['id'];
                }
            }

            if ($categoriaId !== null) {
                $sql = "INSERT INTO pacote_categorias (pacote_id, categoria_id) 
                               VALUES (:pacote_id, :categoria_id)";
                $stmtVincula = $this->pdo->prepare($sql);
                $stmtVincula->execute([
                    ':pacote_id'    => $pacoteId,
                    ':categoria_id' => $categoriaId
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