<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.php");
  exit();
}

function clean($data) {
  return htmlspecialchars(trim($data));
}

/* =========================
   1) TEXT INPUTS
========================= */

$full_name_en = clean($_POST["full_name_en"] ?? "");
$full_name_bn = clean($_POST["full_name_bn"] ?? "");
$father_name  = clean($_POST["father_name"] ?? "");
$mother_name  = clean($_POST["mother_name"] ?? "");
$dob          = clean($_POST["dob"] ?? "");
$birth_place  = clean($_POST["birth_place"] ?? "");
$nationality  = clean($_POST["nationality"] ?? "");

$gender       = clean($_POST["gender"] ?? "");
$marital      = clean($_POST["marital"] ?? "");
$blood_group  = clean($_POST["blood_group"] ?? "");
$height       = clean($_POST["height"] ?? "");
$weight       = clean($_POST["weight"] ?? "");
$id_mark      = clean($_POST["id_mark"] ?? "");

$nid_number      = clean($_POST["nid_number"] ?? "");
$nid_issue_date  = clean($_POST["nid_issue_date"] ?? "");
$passport_number = clean($_POST["passport_number"] ?? "");
$freedom_relation= clean($_POST["freedom_relation"] ?? "");

$mobile          = clean($_POST["mobile"] ?? "");
$email           = clean($_POST["email"] ?? "");
$emergency_name  = clean($_POST["emergency_name"] ?? "");
$emergency_phone = clean($_POST["emergency_phone"] ?? "");

$division     = clean($_POST["division"] ?? "");
$district     = clean($_POST["district"] ?? "");
$upazila      = clean($_POST["upazila"] ?? "");
$post_office  = clean($_POST["post_office"] ?? "");
$postal_code  = clean($_POST["postal_code"] ?? "");

$present_address   = clean($_POST["present_address"] ?? "");
$permanent_address = clean($_POST["permanent_address"] ?? "");

$exam_type        = clean($_POST["exam_type"] ?? "");
$subject          = clean($_POST["subject"] ?? "");
$board_university  = clean($_POST["board_university"] ?? "");
$passing_year     = clean($_POST["passing_year"] ?? "");
$result_type      = clean($_POST["result_type"] ?? "");
$result_value     = clean($_POST["result_value"] ?? "");
$roll_number      = clean($_POST["roll_number"] ?? "");
$reg_number       = clean($_POST["reg_number"] ?? "");
$duration         = clean($_POST["duration"] ?? "");
$medium           = clean($_POST["medium"] ?? "");

$quota         = clean($_POST["quota"] ?? "");
$age           = clean($_POST["age"] ?? "");
$disciplinary  = clean($_POST["disciplinary"] ?? "");
$dismissed     = clean($_POST["dismissed"] ?? "");
$govt_employee = clean($_POST["govt_employee"] ?? "");
$department    = clean($_POST["department"] ?? "");
$designation   = clean($_POST["designation"] ?? "");
$service_id    = clean($_POST["service_id"] ?? "");

$agree = isset($_POST["agree"]) ? 1 : 0;


/* =========================
   2) REQUIRED CHECK
========================= */

if (!$full_name_en || !$dob || !$gender || !$marital || !$nid_number || !$mobile || !$email || !$exam_type || !$age || !$disciplinary || !$dismissed || !$agree) {
  die("❌ Required fields missing. Please go back and fill required fields.");
}


/* =========================
   3) FILE UPLOADS
========================= */

function uploadFile($inputName, $folder, $allowedExt = []) {
  if (!isset($_FILES[$inputName]) || $_FILES[$inputName]["error"] !== UPLOAD_ERR_OK) {
    return "";
  }

  $fileTmp  = $_FILES[$inputName]["tmp_name"];
  $fileName = $_FILES[$inputName]["name"];
  $fileSize = $_FILES[$inputName]["size"];

  // size limit 2MB
  if ($fileSize > 2 * 1024 * 1024) {
    die("❌ File too large (max 2MB): $inputName");
  }

  $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

  if (!empty($allowedExt) && !in_array($ext, $allowedExt)) {
    die("❌ Invalid file type for $inputName");
  }

  if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
  }

  $newName = uniqid($inputName . "_") . "." . $ext;
  $targetPath = $folder . "/" . $newName;

  if (!move_uploaded_file($fileTmp, $targetPath)) {
    die("❌ Upload failed: $inputName");
  }

  return $targetPath;
}

$photo_path = uploadFile("photo", "uploads/photos", ["jpg", "jpeg", "png", "webp"]);
$nid_copy_path = uploadFile("nid_copy", "uploads/nid", ["jpg", "jpeg", "png", "pdf"]);
$certificate_copy_path = uploadFile("certificate_copy", "uploads/certificates", ["jpg", "jpeg", "png", "pdf"]);
$experience_copy_path = uploadFile("experience_copy", "uploads/experience", ["jpg", "jpeg", "png", "pdf"]);


/* =========================
   4) INSERT INTO DATABASE
========================= */

$sql = "INSERT INTO applications (
  full_name_en, full_name_bn, father_name, mother_name, dob, birth_place, nationality,
  gender, marital, blood_group, height, weight, id_mark,
  nid_number, nid_issue_date, passport_number, freedom_relation,
  mobile, email, emergency_name, emergency_phone,
  division, district, upazila, post_office, postal_code, present_address, permanent_address,
  exam_type, subject, board_university, passing_year, result_type, result_value, roll_number, reg_number, duration, medium,
  quota, age, disciplinary, dismissed, govt_employee, department, designation, service_id,
  photo_path, nid_copy_path, certificate_copy_path, experience_copy_path,
  agree
) VALUES (
  :full_name_en, :full_name_bn, :father_name, :mother_name, :dob, :birth_place, :nationality,
  :gender, :marital, :blood_group, :height, :weight, :id_mark,
  :nid_number, :nid_issue_date, :passport_number, :freedom_relation,
  :mobile, :email, :emergency_name, :emergency_phone,
  :division, :district, :upazila, :post_office, :postal_code, :present_address, :permanent_address,
  :exam_type, :subject, :board_university, :passing_year, :result_type, :result_value, :roll_number, :reg_number, :duration, :medium,
  :quota, :age, :disciplinary, :dismissed, :govt_employee, :department, :designation, :service_id,
  :photo_path, :nid_copy_path, :certificate_copy_path, :experience_copy_path,
  :agree
)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
  ":full_name_en" => $full_name_en,
  ":full_name_bn" => $full_name_bn,
  ":father_name" => $father_name,
  ":mother_name" => $mother_name,
  ":dob" => $dob,
  ":birth_place" => $birth_place,
  ":nationality" => $nationality,

  ":gender" => $gender,
  ":marital" => $marital,
  ":blood_group" => $blood_group,
  ":height" => $height ?: null,
  ":weight" => $weight ?: null,
  ":id_mark" => $id_mark,

  ":nid_number" => $nid_number,
  ":nid_issue_date" => $nid_issue_date ?: null,
  ":passport_number" => $passport_number,
  ":freedom_relation" => $freedom_relation,

  ":mobile" => $mobile,
  ":email" => $email,
  ":emergency_name" => $emergency_name,
  ":emergency_phone" => $emergency_phone,

  ":division" => $division,
  ":district" => $district,
  ":upazila" => $upazila,
  ":post_office" => $post_office,
  ":postal_code" => $postal_code,
  ":present_address" => $present_address,
  ":permanent_address" => $permanent_address,

  ":exam_type" => $exam_type,
  ":subject" => $subject,
  ":board_university" => $board_university,
  ":passing_year" => $passing_year ?: null,
  ":result_type" => $result_type,
  ":result_value" => $result_value,
  ":roll_number" => $roll_number,
  ":reg_number" => $reg_number,
  ":duration" => $duration,
  ":medium" => $medium,

  ":quota" => $quota,
  ":age" => $age,
  ":disciplinary" => $disciplinary,
  ":dismissed" => $dismissed,
  ":govt_employee" => $govt_employee,
  ":department" => $department,
  ":designation" => $designation,
  ":service_id" => $service_id,

  ":photo_path" => $photo_path,
  ":nid_copy_path" => $nid_copy_path,
  ":certificate_copy_path" => $certificate_copy_path,
  ":experience_copy_path" => $experience_copy_path,

  ":agree" => $agree
]);

echo "✅ Application Submitted Successfully!";
