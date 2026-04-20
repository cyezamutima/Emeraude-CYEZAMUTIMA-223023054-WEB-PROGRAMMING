<?php
require_once 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $day = $_POST['day'] ?? '';
    $month = $_POST['month'] ?? '';
    $year = $_POST['year'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pin = trim($_POST['pin_code'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $country = $_POST['country'] ?? '';
    $hobbies = $_POST['hobbies'] ?? [];
    $otherHobby = trim($_POST['other_hobby'] ?? '');
    $course = $_POST['course'] ?? '';

    $dob = sprintf('%04d-%02d-%02d', (int)$year, (int)$month, (int)$day);
    $hobbiesText = $hobbies ? implode(', ', $hobbies) : null;

    $stmt = $conn->prepare("INSERT INTO students (
        first_name, last_name, dob, email, mobile, gender, address,
        city, pin_code, state, country, hobbies, other_hobby,
        class_x_board, class_x_percentage, class_x_year,
        class_xii_board, class_xii_percentage, class_xii_year,
        graduation_board, graduation_percentage, graduation_year,
        masters_board, masters_percentage, masters_year,
        course_applied
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        'ssssssssssssssssssssssssss',
        $firstName, $lastName, $dob, $email, $mobile, $gender, $address,
        $city, $pin, $state, $country, $hobbiesText, $otherHobby,
        $_POST['x_board'], $_POST['x_percentage'], $_POST['x_year'],
        $_POST['xii_board'], $_POST['xii_percentage'], $_POST['xii_year'],
        $_POST['grad_board'], $_POST['grad_percentage'], $_POST['grad_year'],
        $_POST['masters_board'], $_POST['masters_percentage'], $_POST['masters_year'],
        $course
    );

    if ($stmt->execute()) {
        $message = 'Registration submitted successfully.';
    } else {
        $message = 'Error saving data: ' . $stmt->error;
    }
    $stmt->close();
}

function selected($value, $compare) {
    return $value === $compare ? 'selected' : '';
}

function checked($value, $list) {
    return is_array($list) && in_array($value, $list) ? 'checked' : '';
}

$countries = [
    'India', 'United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'France', 'Japan', 'China', 'Singapore'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration Form</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; margin: 0; padding: 20px; }
        .container { max-width: 760px; margin: auto; background: #fff; border: 1px solid #ccc; padding: 20px; }
        h1 { text-align: center; margin-bottom: 20px; }
        .row { display: flex; align-items: center; margin-bottom: 10px; }
        .label { width: 170px; font-weight: bold; }
        .input-field { flex: 1; }
        input[type=text], input[type=email], select, textarea { width: 100%; padding: 6px 8px; border: 1px solid #aaa; border-radius: 2px; }
        textarea { min-height: 80px; resize: vertical; }
        .radio-group, .checkbox-group { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .checkbox-group input { margin-right: 4px; }
        .qualification-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .qualification-table th, .qualification-table td { border: 1px solid #aaa; padding: 6px; text-align: left; }
        .qualification-table th { background: #eee; }
        .button-row { text-align: center; margin-top: 16px; }
        .button-row input { width: 100px; padding: 6px; margin: 0 6px; }
        .note { font-size: 0.9em; color: #555; margin-top: -8px; margin-bottom: 12px; }
        .message { margin-bottom: 16px; padding: 10px; background: #e0ffe0; border: 1px solid #b2d8b2; color: #205020; }
    </style>
</head>
<body>
<div class="container">
    <h1>STUDENT REGISTRATION FORM</h1>
    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <div class="row">
            <div class="label">FIRST NAME</div>
            <div class="input-field"><input type="text" name="first_name" required></div>
        </div>
        <div class="row">
            <div class="label">LAST NAME</div>
            <div class="input-field"><input type="text" name="last_name" required></div>
        </div>
        <div class="row">
            <div class="label">DATE OF BIRTH</div>
            <div class="input-field" style="display:flex; gap:8px;">
                <select name="day" required>
                    <option value="">Day</option>
                    <?php for ($i = 1; $i <= 31; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <select name="month" required>
                    <option value="">Month</option>
                    <?php
                    $months = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
                    foreach ($months as $num => $name): ?>
                        <option value="<?= $num ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="year" required>
                    <option value="">Year</option>
                    <?php for ($y = date('Y'); $y >= 1980; $y--): ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="label">EMAIL ID</div>
            <div class="input-field"><input type="email" name="email" required></div>
        </div>
        <div class="row">
            <div class="label">MOBILE NUMBER</div>
            <div class="input-field"><input type="text" name="mobile" required></div>
        </div>
        <div class="row">
            <div class="label">GENDER</div>
            <div class="input-field radio-group">
                <label><input type="radio" name="gender" value="Male" required> Male</label>
                <label><input type="radio" name="gender" value="Female" required> Female</label>
            </div>
        </div>
        <div class="row">
            <div class="label">ADDRESS</div>
            <div class="input-field"><textarea name="address" required></textarea></div>
        </div>
        <div class="row">
            <div class="label">CITY</div>
            <div class="input-field"><input type="text" name="city" required></div>
        </div>
        <div class="row">
            <div class="label">PIN CODE</div>
            <div class="input-field"><input type="text" name="pin_code" required></div>
        </div>
        <div class="row">
            <div class="label">STATE</div>
            <div class="input-field"><input type="text" name="state" required></div>
        </div>
        <div class="row">
            <div class="label">COUNTRY</div>
            <div class="input-field">
                <select name="country" required>
                    <?php foreach ($countries as $countryOption): ?>
                        <option value="<?= $countryOption ?>" <?= selected($countryOption, 'India') ?>><?= $countryOption ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="row" style="align-items:flex-start;">
            <div class="label">HOBBIES</div>
            <div class="input-field checkbox-group">
                <label><input type="checkbox" name="hobbies[]" value="Drawing"> Drawing</label>
                <label><input type="checkbox" name="hobbies[]" value="Singing"> Singing</label>
                <label><input type="checkbox" name="hobbies[]" value="Dancing"> Dancing</label>
                <label><input type="checkbox" name="hobbies[]" value="Sketching"> Sketching</label>
                <label>Others <input type="text" name="other_hobby" style="width:160px;"></label>
            </div>
        </div>
        <div class="row" style="margin-top: 12px;">
            <div class="label">QUALIFICATION</div>
            <div class="input-field">
                <table class="qualification-table">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Examination</th>
                        <th>Board</th>
                        <th>Percentage</th>
                        <th>Year of Passing</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Class X</td>
                        <td><input type="text" name="x_board" maxlength="10"></td>
                        <td><input type="text" name="x_percentage" maxlength="7"></td>
                        <td><input type="text" name="x_year" maxlength="4"></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Class XII</td>
                        <td><input type="text" name="xii_board" maxlength="10"></td>
                        <td><input type="text" name="xii_percentage" maxlength="7"></td>
                        <td><input type="text" name="xii_year" maxlength="4"></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Graduation</td>
                        <td><input type="text" name="grad_board" maxlength="10"></td>
                        <td><input type="text" name="grad_percentage" maxlength="7"></td>
                        <td><input type="text" name="grad_year" maxlength="4"></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Masters</td>
                        <td><input type="text" name="masters_board" maxlength="10"></td>
                        <td><input type="text" name="masters_percentage" maxlength="7"></td>
                        <td><input type="text" name="masters_year" maxlength="4"></td>
                    </tr>
                </table>
                <div class="note">(10 char max) (upto 2 decimal)</div>
            </div>
        </div>
        <div class="row">
            <div class="label">COURSES APPLIED FOR</div>
            <div class="input-field radio-group">
                <label><input type="radio" name="course" value="BCA" required> BCA</label>
                <label><input type="radio" name="course" value="B.Com" required> B.Com</label>
                <label><input type="radio" name="course" value="B.Sc" required> B.Sc</label>
                <label><input type="radio" name="course" value="B.A" required> B.A</label>
            </div>
        </div>
        <div class="button-row">
            <input type="submit" value="Submit">
            <input type="reset" value="Reset">
        </div>
    </form>
</div>
</body>
</html>