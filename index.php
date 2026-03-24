<?php 

    echo "Olá mundo em PHP! <br>";
    //PHP é uma linguagem server-side (roda no servidor)

    /*/ABRE <----

    Inicialmente, o PHP era utilizado diretamente com o HTML, hoje em dia temos 
    frameworks gamechanger como o Laravel que funciona tipo o Spring, com arquitetura MVC.

    /*/// FECHA COM O ASTERISCO BARRA AQUI DEPOIS < ------


    echo "Este sou eu printando algo em PHP! <br>";
    print "Printanto com PHP, o de cima é echo <br>";
    var_dump("Olá mundo <br>"); //Mostra o tipo da variável (prob não será util para o cliente)

    //Criando variáveis, no php não precisa tipar as variáveis igual o java, é flexivel
    $nome = "Rodrigo <br>";
    $idade = 17;
    $valor = 25.9;
    $boolean = true;
    //Fora a sintaxe não tem coisa muito nova não, o boolean é bool só
    echo $nome;
    echo $idade;
    echo $nome . 'idade:' . $idade;
    //Usamos o "." para concatenar no php (diferente do java q é o "+")
    $a = 10;
    $b = 5;

    // +, -, *, /, % igual o java operadores lógicos

    //operadores de comparação
    //iguais o java exceto que o === e !== comparam o valor da variável e o tipo também
    // =, !=, ===, !==, >, <, >= e <=

    $a = 5;
    $b = '10';
    var_dump($a === $b);

    //operadores lógicos
    //&& 'and', || 'or', ! 'not' igualzin o java

    $a = true;
    $b = false;
    
    var_dump(!$b); 

    function saudacao($nome, $idade){
        return "Olá, $nome, tudo bem? Você tem $idade anos";
    } //<-- Aqui criamos a função, semelhante ao java, apenas mudou a questão da variável (lembrando q isso não é um método pois retorna algo)
    //E da pra ver a diferença que não preciamos tipar a função (na real parece mais javaScript mesmo)

    echo saudacao("Rodrigo", 17); //<-- basicamente demos um print na função e inserimos o valor $nome = "Rodrigo" e $idade = 20

    

    function calcTemp($temp){
        if($temp <= 0){
            return "Muito frio (amo)";
        }else if($temp > 0 && $temp <=10){
            return "Tá friozinho até";
        }else if($temp > 10 && $temp <= 25 ){
            return "Calor";
        }else if(temp > 25){
            return "Calor extremo0";
        }else{
            return "Erro, tente novamente mais tarde";
        }
    }

    echo calcTemp(-1);

    

    //Acho que aqui vc já conseguiu entender que o If, Else e ElseIf não mudaram em relação ao Java

   
    $num = 67;
    switch ($num){
        case 1: echo "Você digitou 1"; break;
        case 2: echo "Você digitou 2"; break;
        case 67: echo "Deixa de ser bobo"; break; //haha
        default: echo "Você digitou algo diferente de 1 ou 2"; //break só é necessário se tiver algo depois do default
    }

    //Switch case não mudou também (precisa do break a não ser que queiramos fazer cascata) mas tem uma maneira nova e melhor de fazer, não vamos ver muito sobre isso por agora pra não ter B.O

    

    for($i = 0; $i <= 10; $i ++){
        echo "$i <br>";
    }

    //for é o de sempre, só muda a sintaxe da variável

    

    $i = 0;

    while($i < 11){
        $i++;
        print "$i <br>";
    }

    

    $frutas = ['Maçã' => 'M', 'Banana' => 'B', 'Uva' => 'U', 'Melancia' => 'M'];
    //Nada novo até ai

    print_r($frutas);
    //isso aqui serve para printar coisas complexas como Lista, array, objetos. É praticamente um forEach automático

    foreach ($frutas as $fruta => $categorias){ //isso é relação de chave -> valor onde a fruta é a chave e a categoria o valor
        echo $fruta . ' da categoria '. $categorias .'<br>';
    }
    //Aq foi basicamente um forEach pra exibir cada fruta cadastrada (bonitinho só com o nome e sem o id/index)
    //Isso que eu botei foi depois, é um array associativo/multidimensinal que atribuiu as frutas a categorias (avançado)

    class Pessoa{
        public $nome;
        public $idade;

        function MostraNI($nome, $idade){
            return "Olá" . $this->nome .", você tem " . $this->idade . " anos!";
        }//o $this - > tem função parecida com o this do java já que não é obrigatório construtor, só se for necessário
        //no caso acessar (um valor) o que está fora da função e dentro de uma classe

        //ai o construtor seria isso aqui:
//          public function __construct($nome, $idade) {
//        $this->nome = $nome;
//        $this->idade = $idade;
//       }
    }

    $pessoa = new Pessoa();
    $pessoa->$nome = "Rodrigo";
    $pessoa->$idade = 17;

    echo $pessoa->MostraNI();
    //Já começa a ir se acostumando com ->



    






?>