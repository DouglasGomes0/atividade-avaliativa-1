<!-- ATIVIADADE -->
<?php
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\isNull;

require_once ('./classes/Pedido.php');

class PedidoTest extends TestCase
{
    //preço não pode ser negativo
    public function testPrecoNaoPodeSerNegativo()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Pedido;
        $p->adicionarItem("shampoo", -10.00, 1);

    }
    //quantidade não pode ser menor q zero
    public function testQuantidadeNaoPodeSerMenorQueZero()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Pedido;
        $p->adicionarItem("shampoo", 10.00, -2);
    }

    //testar erro de aplicação de desconto negativa
    public function testNaoDeveAplicarDescontoNegativo()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Pedido;
        $p->aplicarDesconto(-10);
    }
    //testar erro de aplicação de desconto maior que 100
    public function testNaoDeveAplicarDescontoMaiorQue100()
    {
        $this->expectException(InvalidArgumentException::class);
        $p = new Pedido;
        $p->aplicarDesconto(134);
    }
    //calcular o total
    public function testdeveCalcularOTotal()
    {
        $pedido = new Pedido;
        $pedido->adicionarItem("shampoo", 10, 1);
        $total = $pedido->calcularTotal();
        $this->assertEquals(10,$total);
    }
    //se o desconto for maior que 0, aplicar ele
    public function testDeveAplicarDesconto()
    {
        $pedido = new Pedido;
        $pedido->adicionarItem("shampoo", 10, 1);
        $pedido->aplicarDesconto(10);
        $total = $pedido->calcularTotal();
        $this->assertEquals(9, $total);
    }
    //contar a quabtidade de itens
    public function testDeveTerAMesmaQuantidadeDeItensQueOAdicionado()
    {
        $pedido = new Pedido();
        $pedido->adicionarItem("shampoo", 10, 1);
        $pedido->adicionarItem("condicionador", 12, 1);
        $pedido->adicionarItem("pente", 11, 1);
        $total = $pedido->quantidadeItens();
        $this->assertEquals(3, $total);
    }
    //verificar se não tem nenhum item no pedido
    public function testDeveRetornarTrueSeEstiverVazio()
    {
        $pedido = new Pedido();
        $total = $pedido->estaVazio();
        $this->assertTrue($total);
    }
}
?>