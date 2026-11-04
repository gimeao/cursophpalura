<?php

// function lancamentoOuNao ( int $filme) :void {
//      if($filme> 2019){
//         echo "esse  filme é um lançamento";
//      }else{
//         echo " esse filme não é um lançamento";
//      }
        


// }
// lancamentoOuNao(2009)


// function incluidoNoPlano1 ( bool $plano, int $filme): bool {

// return  $plano || $filme>2018;
// }
//   if(incluidoNoPlano1(true,2010)){
//    echo "está incluido no plano";
//    }else{
//      echo"Não ícluido no plano";
//    }


function numeros (int $numero,int $numero1,string $operacao) {
   
  $soma=$numero + $numero1;
      $subtracao=$numero-$numero1;
      $multiplicacao=$numero*$numero1;
      $divisao=$numero/$numero1;
      if($operacao=="+"){
        echo"a soma é $soma";
      }
      elseif($operacao=="-"){
        echo"a subtração é $subtracao";
      }
      elseif($operacao=="*"){
        echo"a multiplacação é $multiplicacao";
      }
      elseif($operacao=="/"){
        echo "a divisão é $divisao";
      }
}


    
     


?>