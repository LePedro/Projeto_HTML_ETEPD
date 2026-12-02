<?php
/**
 * logout.php
 *
 * Encerra a sessão do usuário e redireciona para index.php.
 *
 * @author Pedro Henrique Sales de Lima
 */
session_start();
session_unset();
session_destroy();
header('Location: index.php');
exit;