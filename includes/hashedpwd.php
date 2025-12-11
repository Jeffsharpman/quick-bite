<?php

function hashText($data){
  $savedData = $data;
  $salt = bin2hex(random_bytes(16));
  $pepper = 'a secret pepper string';

  $dataToHash = $savedData . $salt . $pepper;
  $hash = hash('sha256', $dataToHash);

  return $data;
};

function hashPassword($data){
  $options = [
    'cost' => 12
  ];

  $hashed_password = password_hash($data, PASSWORD_BCRYPT, $options);
  return $hashed_password;
};
?>