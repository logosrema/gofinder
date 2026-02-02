<?php

class AccountModel extends Database
{
  public static function FetchTransactionData($page, $limit): array
{
    $startpoint = ($page - 1) * $limit;

    $data = parent::select(
        "SELECT 
            trans_id,
            account_change,
            balance,
            dateTime,
            game_type,
            order_id,
            order_type,
            date_created
        FROM transaction
        ORDER BY trans_id DESC
        LIMIT ?, ?",
        [
            $startpoint,
            $limit
        ]
    );

     $total = parent::count("SELECT COUNT(*) FROM transaction");

    return ['data'  => $data,  'total' => $total];
}


}
