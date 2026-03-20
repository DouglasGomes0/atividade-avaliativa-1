<?php

class Pedido
{
    private array $itens = [];
    private float $desconto = 0.0;

    public function adicionarItem(string $nome, float $preco, int $quantidade): void
    {
        if ($preco < 0) {
            throw new InvalidArgumentException("Preço não pode ser negativo");
        }

        if ($quantidade <= 0) {
            throw new InvalidArgumentException("Quantidade deve ser maior que zero");
        }

        $this->itens[] = [
            'nome' => $nome,
            'preco' => $preco,
            'quantidade' => $quantidade
        ];
    }

    public function aplicarDesconto(float $percentual): void
    {
        if ($percentual < 0 || $percentual > 100) {
            throw new InvalidArgumentException("Desconto inválido");
        }

        $this->desconto = $percentual;
    }

    public function calcularTotal(): float
    {
        $total = 0;

        foreach ($this->itens as $item) {
            $total += $item['preco'] * $item['quantidade'];
        }

        if ($this->desconto > 0) {
            $total -= ($total * ($this->desconto / 100));
        }

        return $total;
    }

    public function quantidadeItens(): int
    {
        return count($this->itens);
    }

    public function estaVazio(): bool
    {
        return empty($this->itens);
    }
}
?>