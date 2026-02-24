<?php
function has_role($roles){
  $u = current_user();
  $roles = (array)$roles;
  return $u && in_array($u['role'], $roles, true);
}
function require_role($roles){
  if (!has_role($roles)) {
    http_response_code(403);
    die('Forbidden');
  }
}
