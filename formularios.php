<?php

function campoEnviado(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? $valor : '';
}

function campoPreenchido(string $valor): bool
{
    return preg_match('/[^\s\x{FEFF}]/u', $valor) === 1;
}

function escaparCampo(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function estadoCampo(bool $enviado, bool $valido): string
{
    if (!$enviado) {
        return '';
    }

    return $valido ? ' is-valid' : ' is-invalid';
}
