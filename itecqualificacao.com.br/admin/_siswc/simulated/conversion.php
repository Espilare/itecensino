<br/><br/><br/><br/><br/>

<?php
$Delete = new Delete;
$Create = new Create;
 
// CONVERSÃO DO SISTEMA DE ORDERS

// FAZ LOOP NA ORDERS PARA ISOLAR COMPRAS DE UM ÚNICO USUÁRIO
$ArrUsers = array();

$Read->ExeRead(DB_USERS, "WHERE user_level < :l", "l=6");
foreach ($Read->getResult() as $User):
    $Read->ExeRead(DB_SIMUL_ORDERS, "WHERE user_id = :id", "id={$User['user_id']}");
    if ($Read->getResult()):
        $ArrUsers[$User['user_id']]['items'] = array();
        
        foreach ($Read->getResult() as $OrdItems):
            $ArrUsers[$User['user_id']]['order_purchase_date'] = $OrdItems['order_purchase_date'];
            $ArrUsers[$User['user_id']]['order_src'] = $OrdItems['order_src'];
            $ArrUsers[$User['user_id']]['order_status'] = $OrdItems['order_status'];
            $ArrUsers[$User['user_id']]['order_transaction'] = $OrdItems['order_transaction'];
            $ArrUsers[$User['user_id']]['items'][] = $OrdItems['simulated_id'];
        endforeach;
    endif;
endforeach;

$Delete->ExeDelete(DB_SIMUL_ORDERS, "WHERE user_id IS NOT NULL", "1=1");

foreach ($ArrUsers as $Key => $Data):
    $OrderData = [
        'user_id' => $Key,
        'simulated_id' => 1,
        'order_src' => $Data['order_src'],
        'order_gateway' => 'Hotmart',
        'order_status' => 1,
        'order_payment_type' => $Data['order_status'],
        'order_transaction' => $Data['order_transaction'],
        'order_purchase_date' => $Data['order_purchase_date']
    ];

    // var_dump($OrderData);
    $Create->ExeCreate(DB_SIMUL_ORDERS, $OrderData);
    $NewOrder = $Create->getResult();
    foreach ($Data['items'] as $Items):

        $Read->ExeRead(DB_SIMUL, "WHERE course_id = :id", "id={$Items}");
        $Name = $Read->getResult()[0]['course_title'];
        $Price = $Read->getResult()[0]['course_vendor_price'];

        $NewItem = [
            'order_id' => $NewOrder,
            'simulated_id' => $Items,
            'item_name' => $Name,
            'item_price' => $Price
        ];
        $Create->ExeCreate(DB_SIMUL_ORDERS_ITEMS, $NewItem);
    endforeach;
    
endforeach;

echo 'pronto';