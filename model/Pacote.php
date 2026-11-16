<?php

class Pacote {
    private ?int $id;
    //igual no typescript, é um atributo opcional. Lá é var?: tipoDeDado
    //o motivo do id ser opcional é que o banco já gera esse id, mas ter ele na classe é útil para algumas consultas.
    //se o objeto esta sendo criado para ser cadastrado, nao faz sentido exigir id, ao meu ver.
    private string $nome;
    private string $descricao;
    private float $valor;
    private string $imagem;
    private int $qtdDisponivel;
    private array $categorias = [];

    public function __construct(?int $id = null) {
        $this->id = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): Pacote
    {
        $this->nome = $nome;
        return $this;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): Pacote
    {
        $this->descricao = $descricao;
        return $this;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

    public function setValor(float $valor): Pacote
    {
        $this->valor = $valor;
        return $this;
    }

    public function getImagem(): string
    {
        return $this->imagem;
    }

    public function setImagem(string $imagem): Pacote
    {
        $this->imagem = $imagem;
        return $this;
    }

    public function getQtdDisponivel(): int
    {
        return $this->qtdDisponivel;
    }

    public function setQtdDisponivel(int $qtdDisponivel): Pacote
    {
        $this->qtdDisponivel = $qtdDisponivel;
        return $this;
    }

    public function getCategorias(): array
    {
        return $this->categorias;
    }

    public function setCategorias(array $categorias): Pacote
    {
        $this->categorias = $categorias;
        return $this;
    }
}