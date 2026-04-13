<?php
// 01
for ($i = 1; $i <= 500; $i++) {    echo $i . " ";}
echo "\n\n";

// 02
for ($i = 20; $i >= 1; $i--) {    echo $i . " ";}
echo "\n\n";

// 03
$numero = readline("Digite um número: ");
for ($i = 1; $i <= 10; $i++) {    echo "$numero x $i =" . ($numero * $i) . "\n";}
echo "\n";

// 04
$soma = 0;
for ($i = 1; $i <= 100; $i++) {    $soma += $i;}
echo "Resultado: $soma\n\n";

// 05
$num = readline("Digite um número: ");$fatorial = 1;
for ($i = 1; $i <= $num; $i++) {    $fatorial *= $i;}
echo "Fatorial de $num = $fatorial\n\n";

// 06
do {    echo "\n1 - Home\n";    echo "2 - Cadastro\n";    echo "3 - Login\n";    echo "4 - Sair\n";
$opcao = readline("Escolha uma opção: ");
} while ($opcao != 4);
echo "Saindo do menu...\n\n";

// 07
$soma = 0;
do {    $valor = readline("Digite um número (0 para sair): ");    $soma += $valor;
} while ($valor != 0);
echo "Soma total: $soma\n\n";

// 08
$secreto = 777;
do {    $palpite = readline("Digite um palpite: ");
if ($palpite > $secreto) {        echo "Menor!\n";    } elseif ($palpite < $secreto) {        echo "Maior!\n";    }
} while ($palpite != $secreto);
echo "Parabéns, você acertou!\n";
?> 