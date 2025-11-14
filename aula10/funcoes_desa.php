<?php
    function MediaSemParSemRet(){
        $v = func_get_args();
        $t = func_num_args();
        $s = 0;
        for ($i=0; $i < $t; $i++) { 
            $s = $s + $v[$i];
        }
        $s = $s / $t;
        if ($s >= 6) {
            echo "<p>Aluno aprovado com a nota: $s!</p>";
        } else {
            echo "<p>Aluno reprovado com a nota: $s!</p>";
        }
    }

    function MediaSemParComRet(){
        $v = func_get_args();
        $t = func_num_args();
        $s = 0;
        for ($i=0; $i < $t; $i++) { 
            $s = $s + $v[$i];
        }
        $s = $s / $t;
        if ($s >= 6) {
            return "<p>Aluno aprovado com a nota: $s!</p>";
        } else {
            return "<p>Aluno reprovado com a nota: $s!</p>";
        }
    }

    function MediaComParSemRet($v){
        $t = sizeof($v);
        $s = 0;
        for ($i=0; $i < $t; $i++) { 
            $s = $s + $v[$i];
        }
        $s = $s / $t;
        if ($s >= 6) {
            echo "<p>Aluno aprovado com a nota: $s!</p>";
        } else {
            echo "<p>Aluno reprovado com a nota: $s!</p>";
        }
    }
    
    function MediaComParComRet($v){
        $t = sizeof($v);
        $s = 0;
        for ($i=0; $i < $t; $i++) { 
            $s = $s + $v[$i];
        }
        $s = $s / $t;
        if ($s >= 6) {
            return "<p>Aluno aprovado com a nota: $s!</p>";
        } else {
            return "<p>Aluno reprovado com a nota: $s!</p>";
        }
    }
?>