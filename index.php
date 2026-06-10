<?php

$pessoas = [
     [
        'id'=>'1',
        'nome'=>'eduardo',
        'idade'=>'12',
        'trabalho'=>'professor',
        'salario'=>'1000',
     ],
     [
        'id'=>'2',
        'nome'=>'dherry',
        'idade'=>'15',
        'trabalho'=>'motorista',
        'salario'=>'900',
     ],
     [
        'id'=>'3',
        'nome'=>'lucas',
        'idade'=>'20',
        'trabalho'=>'pedreiro',
        'salario'=>'800',
     ],
     [
        'id'=>'4',
        'nome'=>'suelen',
        'idade'=>'40',
        'trabalho'=>'programa',
        'salario'=>'gratuito',
     ],
     [
        'id'=>'5',
        'nome'=>'neria',
        'idade'=>'40',
        'trabalho'=>'cozinheira',
        'salario'=>'1000',
     ],
     [
        'id'=>'6',
        'nome'=>'elizangela',
        'idade'=>'40',
        'trabalho'=>'uber',
        'salario'=>'1000',
     ],
     [
        'id'=>'7',
        'nome'=>'jony',
        'idade'=>'15',
        'trabalho'=>'barbeiro',
        'salario'=>'1000',
     ],
     [
        'id'=>'8',
        'nome'=>'esther',
        'idade'=>'17',
        'trabalho'=>'baba',
        'salario'=>'700',
     ],
     [
        'id'=>'9',
        'nome'=>'murilo',
        'idade'=>'17',
        'trabalho'=>'desenbargador',
        'salario'=>'2000',
     ],


    ];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <table>
        <th>id</th>
        <th>nome</th>
        <th>idade</th>
        <th>trabalho</th>
        <th>salario</th>
        <tr>
        <?php foreach($pessoas as $pessoa):?>
            <td><?php echo $pessoa ['id'] ?></td>
            <td><?php echo $pessoa ['nome'] ?></td>
            <td><?php echo $pessoa ['idade'] ?></td>
            <td><?php echo $pessoa ['trabalho'] ?></td>
            <td><?php echo $pessoa ['salario'] ?></td>
        </tr> 
        <?php endforeach ?>
            <td>10</td>
            <td>regina</td>
            <td>20</td>
            <td>dentista</td>
            <td>7.500 </td>
        </tr>
        </table>
    </body>
    </html>