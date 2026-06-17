<?php
function salvarImagemLivro(array $arquivo, ?string &$erro): ?string {
    $erro = null;

    if (empty($arquivo['name']) || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Erro no upload da imagem (código ' . $arquivo['error'] . ').';
        return null;
    }

    $maxBytes = 3 * 1024 * 1024;
    if ($arquivo['size'] > $maxBytes) {
        $erro = 'A imagem não pode ter mais de 3 MB.';
        return null;
    }

    $tiposPermitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($arquivo['tmp_name']);
    if (!array_key_exists($mime, $tiposPermitidos)) {
        $erro = 'Formato inválido. Use JPG, PNG ou WEBP.';
        return null;
    }

    $ext = $tiposPermitidos[$mime];
    $dir = __DIR__ . '/../img/uploads/livros/';

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $nome    = 'livro_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destino = $dir . $nome;

    if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
        $erro = 'Não foi possível salvar a imagem no servidor.';
        return null;
    }

    return 'img/uploads/livros/' . $nome;
}

function excluirImagemLivro(string $imagem): void {
    if (!$imagem || $imagem === 'img/sem-capa.svg') return;

    $caminho = __DIR__ . '/../' . $imagem;
    if (file_exists($caminho)) {
        unlink($caminho);
    }
}
