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

     if($operacao=="+"){
       return ($numero+$numero1);
      }
     elseif($operacao=="-"){
     return ($numero-$numero1);
      }
      elseif($operacao=="*"){
       return($numero*$numero1);
      }
      elseif($operacao=="/"){
        if($numero==0){
          echo"Não é possivel efectuar a divisão";
        }
       return($numero/$numero1);
      }
      else{
        echo"operação inválida";
      }
      
}


    
     


?>