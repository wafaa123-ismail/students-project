<?php
//مصفوفة الطلاب بحيث كل عنصر يمثل طالب وبيحتوي ع الاسم + الدرجة + العمر
$students = [
    ["name"=>"Alaa","grade"=>92,"age"=>20],
    ["name"=>"Wafaa","grade"=>76,"age"=>22],
    ["name"=>"Rana","grade"=>84,"age"=>19],
    ["name"=>"Saja","grade"=>66,"age"=>21],
    ["name"=>"Huda","grade"=>56,"age"=>23],
];

//هان حطيت دالة عشان احسب حالة الطالب حسب درجته
function calculateStatus($grade){

    // اذا الدرجة  90 => ممتاز
    if($grade >= 90) return "ممتاز";
    
    // اذا الدرجة  80 => جيد جدا
    elseif($grade >= 80) return "جيد جدا";

    // اذا الدرجة    70 => جيد
    elseif($grade >= 70) return "جيد";
    
    // اذا الدرجة   60 => مقبول
    elseif($grade >= 60) return "مقبول";

    //غير هيك النتيجة بتكون راسب
    else return "راسب";
}
// هان حطيت متغيرات عشان احسب الاحصائيات
//عشان اخزن اعلى درجة
$max = 0;
// عشان اخزن اقل درجة
$min = 100;
//مجموع الدرجات
$total = 0;
// عدد الطلاب الناجحين
$countPassed = 0;
// عدد الطلاب 
$countStudents = count($students);

//for loop  للمرور على الطلاب
for($i = 0; $i < count($students); $i++){

    //اخد درجة الطالب
    $g = $students[$i]["grade"];

    // بيعمل تحديث اعلى درجة
    if($g > $max) $max = $g;

    // بيعمل تحديث اقل درجة
    if($g < $min) $min = $g;

    //جمع الدرجات
    $total += $g;

    //حساب عدد الناجحين
    if($g >= 60) $countPassed++;
}
// حساب المعدل 

$avg = $total / count($students);
?>


<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Students Dashboard</title>

<style>
body {
    font-family: Arial;
    background: #f0f2f5;
    direction: rtl;
    margin: 0;
}

.container {
    width: 80%;
    margin: 40px auto;
}

h1 {
    text-align: center;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #007BFF;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

tr:hover {
    background: #eaf4ff;
}


.stats {
    margin-top: 25px;
    display: flex;
    gap: 10px;
}

.box {
    flex: 1;
    background: white;
    padding: 15px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

.box h3 {
    margin: 5px 0;
    color: #555;
}

.value {
    font-size: 20px;
    font-weight: bold;
    color: #007BFF;
}
</style>

</head>

<body>

<div class="container">

<h1> اسماء الطلاب</h1>

<table>
<tr>
    <th>الاسم</th>
    <th>الدرجة</th>
    <th>العمر</th>
    <th>الحالة</th>
</tr>

<?php

// عشان اعرض بيانات الطلاب
foreach ($students as $st) {
    // حساب الحالة
    $status = calculateStatus($st["grade"]); 

    echo "<tr>";
    // عرض الاسم
    echo "<td>{$st["name"]}</td>";

    // عرض الدرجة
    echo "<td>{$st["grade"]}</td>";

    //عرض العمر
    echo "<td>{$st["age"]}</td>";

    // عرض الحالة  
    echo "<td>$status</td>";
    echo "</tr>";
}
?>

</table>

<div class="stats">

    <div class="box">
        <h3>أعلى درجة</h3>
        <div class="value"><?php echo $max; ?></div>
    </div>

    <div class="box">
        <h3>أقل درجة</h3>
        <div class="value"><?php echo $min; ?></div>
    </div>

    <div class="box">
        <h3>المعدل</h3>
        <div class="value"><?php echo number_format($avg,1); ?></div>
    </div>

    <div class="box">
        <h3>عدد الناجحين</h3>
        <div class="value"><?php echo $countPassed; ?></div>
    </div>

</div>

</div>

</body>
</html>


