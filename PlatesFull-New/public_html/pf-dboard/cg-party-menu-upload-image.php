<?php
include('include-config.php');
header('Content-Type: application/json; charset=utf-8');

function fail($code, $msg, $extra = []) {
  http_response_code($code);
  echo json_encode(array_merge(["ok"=>false,"error"=>$msg], $extra));
  exit;
}

if (!isset($_SESSION['pfd-details']['userID'])) {
  fail(401, "Unauthorized");
}

if (!isset($_FILES['image'])) {
  fail(400, "No file (field name should be 'image')");
}

$f = $_FILES['image'];

// ✅ Important: handle PHP upload errors FIRST
if (!isset($f['error']) || $f['error'] !== UPLOAD_ERR_OK) {
  $map = [
    UPLOAD_ERR_INI_SIZE   => "File too large (server upload_max_filesize).",
    UPLOAD_ERR_FORM_SIZE  => "File too large (form limit).",
    UPLOAD_ERR_PARTIAL    => "Upload incomplete (try again).",
    UPLOAD_ERR_NO_FILE    => "No file selected.",
    UPLOAD_ERR_NO_TMP_DIR => "Server missing temp folder.",
    UPLOAD_ERR_CANT_WRITE => "Server can't write file.",
    UPLOAD_ERR_EXTENSION  => "Upload blocked by PHP extension.",
  ];
  $c = $f['error'] ?? -1;
  fail(400, $map[$c] ?? ("Upload failed. Code: ".$c), ["code"=>$c]);
}

$tmp  = $f['tmp_name'] ?? '';
$name = $f['name'] ?? '';

if ($tmp === '' || !is_uploaded_file($tmp)) {
  // This is the condition that caused "Path cannot be empty"
  fail(400, "Upload temp file missing (mobile upload likely failed).", [
    "tmp_name" => $tmp,
    "name" => $name
  ]);
}

// Folder (filesystem relative to this PHP file)
$partyMenuDocumentsFolder = __DIR__ . '/../dish-images/'; // ✅ stronger than '../dish-images/'

if (!is_dir($partyMenuDocumentsFolder)) {
  // try create
  if (!@mkdir($partyMenuDocumentsFolder, 0755, true)) {
    fail(500, "Upload folder missing and cannot be created.", ["path"=>$partyMenuDocumentsFolder]);
  }
}
if (!is_writable($partyMenuDocumentsFolder)) {
  fail(500, "Upload folder is not writable.", ["path"=>$partyMenuDocumentsFolder]);
}

$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

// iPhone often uploads HEIC/HEIF
if (!in_array($ext, ['jpg','jpeg','png','gif'], true)) {
  fail(400, "Invalid file type. If you're on iPhone, please set Camera format to 'Most Compatible' (JPEG) or upload a JPG/PNG.", [
    "ext" => $ext
  ]);
}

function compress_image($source_url, $destination_url, $quality) {
  $info = @getimagesize($source_url);
  if (!$info || empty($info['mime'])) return false;

  if ($info['mime'] == 'image/jpeg') $image = @imagecreatefromjpeg($source_url);
  elseif ($info['mime'] == 'image/gif') $image = @imagecreatefromgif($source_url);
  elseif ($info['mime'] == 'image/png') $image = @imagecreatefrompng($source_url);
  else return false;

  if (!$image) return false;

  // Convert everything to JPG (your existing behavior)
  $ok = @imagejpeg($image, $destination_url, $quality);
  @imagedestroy($image);

  return $ok ? $destination_url : false;
}

$filename = 'partymenu-wizard-'.time().'-'.rand(1000,9999).'.jpg';
$dest = $partyMenuDocumentsFolder . $filename;

$ok = compress_image($tmp, $dest, 80);
if (!$ok) {
  fail(500, "Compression failed (possibly unsupported image format from phone).");
}

echo json_encode(["ok"=>true,"filename"=>$filename]);
?>