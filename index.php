<?php
$fields = ['full_name','email','phone','dob','gender','course','qualification','address','comments'];
$data = array_fill_keys($fields, '');
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');
  if (mb_strlen($data['full_name']) < 2) $errors[] = 'Enter your full name.';
  if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
  if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $data['phone'])) $errors[] = 'Enter a valid phone number.';
  if (!$data['dob']) $errors[] = 'Select your date of birth.';
  if (!in_array($data['gender'], ['Female','Male','Other','Prefer not to say'], true)) $errors[] = 'Select a gender option.';
  if (!in_array($data['course'], ['Computer Science','Information Technology','Commerce','Business Administration','Other'], true)) $errors[] = 'Select a course.';
  if (!$data['qualification']) $errors[] = 'Enter your highest qualification.';
  if (!$data['address']) $errors[] = 'Enter your address.';
  if (!$errors) $success = true;
}
function h($v) { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Student Registration | ApplyNow</title><link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script></head><body>
<header><a class="logo" href="index.php"><b>A</b> ApplyNow</a><span>ONLINE APPLICATION PORTAL</span></header>
<main class="wrap">
<?php if ($success): ?>
<section class="card result"><div class="success">✓</div><p class="eyebrow">APPLICATION RECEIVED</p>
<h1>Thank you, <?=h($data['full_name'])?>!</h1><p class="muted">Your registration was submitted successfully. Review your details below.</p>
<div class="status"><span>APPLICATION STATUS</span><strong>Successfully submitted</strong></div><h2>Submitted Information</h2>
<div class="details">
<?php foreach (['Full Name'=>'full_name','Email Address'=>'email','Phone Number'=>'phone','Date of Birth'=>'dob','Gender'=>'gender','Course'=>'course','Highest Qualification'=>'qualification','Address'=>'address','Additional Information'=>'comments'] as $label=>$key): if ($data[$key] !== ''): ?>
<div class="detail <?=in_array($key,['address','comments'])?'wide':''?>"><span><?=h($label)?></span><strong><?=nl2br(h($data[$key]))?></strong></div>
<?php endif; endforeach; ?>
</div><div class="actions"><button class="btn" id="printBtn">Print Application</button><a class="btn light" href="index.php">Submit Another Response</a></div>
<p class="tiny">Demo project: submissions are displayed but are not stored in a database.</p></section>
<?php else: ?>
<section class="intro"><p class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</p><h1>Student Application<br><em>&amp; Registration Form</em></h1><p class="muted">Complete the form with accurate information. Fields marked * are required.</p></section>
<?php if ($errors): ?><div class="error"><b>Please correct these details:</b><ul><?php foreach($errors as $e): ?><li><?=h($e)?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="card" id="registrationForm" method="post" action="index.php" novalidate>
<div class="section-title"><b>01</b><h2>Personal Information</h2><small>* Required fields</small></div>
<div class="grid">
<div class="field full"><label for="full_name">Full Name *</label><input id="full_name" name="full_name" value="<?=h($data['full_name'])?>" placeholder="Enter your full name"><small class="field-error"></small></div>
<div class="field"><label for="email">Email Address *</label><input type="email" id="email" name="email" value="<?=h($data['email'])?>" placeholder="name@example.com"><small class="field-error"></small></div>
<div class="field"><label for="phone">Phone Number *</label><input type="tel" id="phone" name="phone" value="<?=h($data['phone'])?>" placeholder="+91 98765 43210"><small class="field-error"></small></div>
<div class="field"><label for="dob">Date of Birth *</label><input type="date" id="dob" name="dob" value="<?=h($data['dob'])?>"><small class="field-error"></small></div>
<div class="field"><label for="gender">Gender *</label><select id="gender" name="gender"><option value="">Select an option</option><?php foreach(['Female','Male','Other','Prefer not to say'] as $v): ?><option value="<?=h($v)?>" <?=$data['gender']===$v?'selected':''?>><?=h($v)?></option><?php endforeach; ?></select><small class="field-error"></small></div>
</div>
<div class="section-title second"><b>02</b><h2>Application Details</h2></div>
<div class="grid">
<div class="field"><label for="course">Course Applying For *</label><select id="course" name="course"><option value="">Choose a course</option><?php foreach(['Computer Science','Information Technology','Commerce','Business Administration','Other'] as $v): ?><option value="<?=h($v)?>" <?=$data['course']===$v?'selected':''?>><?=h($v)?></option><?php endforeach; ?></select><small class="field-error"></small></div>
<div class="field"><label for="qualification">Highest Qualification *</label><input id="qualification" name="qualification" value="<?=h($data['qualification'])?>" placeholder="e.g. PUC / Class 12"><small class="field-error"></small></div>
<div class="field full"><label for="address">Communication Address *</label><textarea id="address" name="address" rows="3" placeholder="Enter your address"><?=h($data['address'])?></textarea><small class="field-error"></small></div>
<div class="field full"><label for="comments">Additional Information <i>(Optional)</i></label><textarea id="comments" name="comments" rows="3" placeholder="Any additional details"><?=h($data['comments'])?></textarea></div>
</div>
<label class="check"><input type="checkbox" id="declaration"><span>I confirm that the information provided is accurate to the best of my knowledge. *</span></label><small class="field-error declaration-error"></small>
<div class="form-foot"><p>Your submitted details will appear on the confirmation page.</p><button class="btn" type="submit">Submit Application →</button></div>
</form><?php endif; ?>
</main><footer><span>© <span id="year"></span> ApplyNow</span><span>Online Application Portal · Academic Project</span></footer>
<script src="script.js"></script></body></html>