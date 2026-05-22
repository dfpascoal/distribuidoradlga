<?php

namespace App\Observers;

use App\Models\Product;

class ProdutoObserver
{
    /**
     * escuta o evento de criação de um produto.
     */
    public function created(Product $produto): void
    {
        //Exemplo: Salva no arquivo de log do Laravel que um produto nasceu
        logger("O produto '{$produto->name}' foi criado com sucesso!");

        //Verifica se o estoque já começou baixo do mínimo e, se sim, envia uma notificação
        if ($produto->stock_quantity < $produto->stock_minimum) {
            //Aqui você pode usar o sistema de notificações do Laravel para alertar os administradores
            //Notification::send($administrators, new LowStockNotification($produto));
            logger("Atenção: O produto '{$produto->name}' já está com estoque baixo!");
        }
    }

    /**
     * escuta o evento de atualização de um produto.
     */
    public function updated(Product $produto): void
    {
        logger("LOG: O produto id '{$produto->id}' foi atualizado. Novos dados: " . json_encode($produto->getChanges()));

        //Se o estoque foi atualizado, verifica se está abaixo do mínimo e, se sim, envia uma notificação
        if ($produto->stock_quantity <= $produto->stock_minimum){
            logger("ALERTA DE ESTOQUE: O produto '{$produto->name}' está com estoque crítico ({$produto->stock_quantity} unidades).");
        }
    }

    /**
     * escuta o evento de exclusão de um produto.
     */
    public function deleted(Product $produto): void
    {
        logger("LOG: O produto '{$produto->name}' foi excluído do sistema.");
        //
    }

    /**
     * escuta o evento de restauração de um produto.
     */
    public function restored(Product $produto): void
    {
        //
    }

    /**
     * escuta o evento de exclusão permanente de um produto.
     */
    public function forceDeleted(Product $produto): void
    {
        //
    }
}
