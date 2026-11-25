<?php

declare(strict_types=1);

namespace App\Includes;

use PDO;
use RuntimeException;
use Throwable;

const MAX_LINE_QUANTITY = 99;

function checkout_order(PDO $db, int $customer, array $cart): void
{
    ksort($cart, SORT_STRING);
    $db->beginTransaction();

    try {
        $find = $db->prepare(
            'SELECT prezzo_prodotto_€, disponibilita FROM prodotti_registrati
             WHERE codice_identificativo_prodotto = ? FOR UPDATE'
        );
        $reduce = $db->prepare(
            'UPDATE prodotti_registrati SET disponibilita = disponibilita - ?
             WHERE codice_identificativo_prodotto = ?'
        );
        $insert = $db->prepare(
            'INSERT INTO lista_acquisti
             (codice_identificativo_acquisto, data_acquisto, codice_identificativo_utente,
              codice_identificativo_prodotto, quantita_prodotto, prezzo_totale_€)
             VALUES (?, CURRENT_DATE, ?, ?, ?, ?)'
        );

        foreach ($cart as $product => $quantity) {
            $find->execute([$product]);
            $row = $find->fetch();
            if (!$row || !is_int($quantity) || $quantity < 1
                || $quantity > MAX_LINE_QUANTITY || $quantity > (int)$row['disponibilita']) {
                throw new OrderUnavailable('Stock has changed. Review the quantities in your cart.');
            }

            [$euros, $cents] = explode('.', $row['prezzo_prodotto_€']);
            $total = ((int)$euros * 100 + (int)$cents) * $quantity;
            $amount = sprintf('%d.%02d', intdiv($total, 100), $total % 100);
            $reduce->execute([$quantity, $product]);
            $insert->execute(['A' . bin2hex(random_bytes(12)), $customer, $product, $quantity, $amount]);
        }

        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

final class OrderUnavailable extends RuntimeException
{
}
