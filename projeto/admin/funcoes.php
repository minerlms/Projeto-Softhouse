<?php
// Apaga uma foto da pasta uploads (basename impede sair da pasta)
function apagarFoto($nomeArquivo) {
    if (!empty($nomeArquivo)) {
        $caminho = __DIR__ . "/uploads/" . basename($nomeArquivo);
        if (is_file($caminho)) {
            unlink($caminho); //Se enviar uma foto nova, apaga a foto antiga 
        }
    }
}