<?php
$students =[
    ["name" =>"mari","grade" =>95, "age"=>20],
    ["name" =>"alaa", "grade"=>65, "age"=>21],
    ["name" =>"noor", "grade"=>70, "age"=>22 ],
    ["name" =>"ahmed","grade"=>85, "age"=>24],
    ["name" =>"yasser","grade"=>60,"age"=>19]
];
function calculatestatus($grade){
    if ($grade >=90){
    return "ممتاز";
    }elseif ($grade >=80){
        return "جيد جدا";
    }elseif ($grade >=70){
        return "جيد";
    }elseif ($grade >=60){
        return "مقبول";
    }else{
        return "راسب";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>student</title>
</head>
<body>
    <h2>بيانات الطلاب</h2>
    <table border ="1">
        <tr>
            <th>الاسم</th>
            <th>الدرجة</th> 
            <th>العمر</th> 
            <th>الحالة</th> 
        </tr>
<?php
$total = 0;
$max   = 0;
$min = 100;
$passed = 0;

foreach ($students as $st){
    $status = calculatestatus($st["grade"]);
    echo "<tr>
    <td>".$st["name"]."</td>
    <td>".$st["grade"]."</td>
    <td>".$st["age"]."</td>
    <td>".$status."</td>
    </tr>;
    $total += $st["grade"];

    if ($st["grade"]> $max)$max = $st["grade"];
    if ($st["grade"]< $min)$min = $st["grade"];
    if ($st["grade"]>=60) $passed++;

    $average = $total/count($students);
    ?>
    </table>
   <h3>الإحصائيات</h3>
<p>أعلى درجة: <?php echo $max; ?></p>
<p>أقل درجة: <?php echo $min; ?></p>
<p>معدل الدرجات: <?php echo $average; ?></p>
<p>عدد الناجحين: <?php echo $passed; ?></p>

</body>
</html>

