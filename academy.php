<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<!-- css links -->
		<link rel="stylesheet" href="project_files/css_files/all.min.css" />
		<link rel="stylesheet" href="project_files/css_files/normalize.css" />
		<link rel="stylesheet" href="project_files/css_files/main.css" />
		<!-- google fonts -->
		<link rel="preconnect" href="https://fonts.googleapis.com" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link
			href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap"
			rel="stylesheet"
		/>
		<style>
			form {
				border: 1px solid #ccc;
				margin: 30px auto 100px;
				width: 800px;
				border-radius: 10px;
			}

			.text {
				text-align: right;
				width: 700px;
				margin: 100px auto 10px;
			}
			.text .box {
				display: flex;
				justify-content: center;
				align-items: center;
			}
			.text .box label {
				width: 150px;
			}
			.text input {
				width: 300px;
				margin: 10px 100px;
				padding: 20px 10px;
				border-radius: 10px;
				border: 1px solid #555;
				height: 40px;
			}
			.text input:focus {
				outline: none;
			}
			p {
				width: 700px;
				margin: 0px auto;
				padding: 0px 30px;
			}
			.rad {
				text-align: right;
				width: 250px;
				padding: 0px 50px;
				margin: 0px auto;
			}
			.rad .box {
				margin: 20px;
				display: flex;
				justify-content: space-between;
				align-items: center;
				width: 100px;
			}
			.rad .box input {
				width: 20px;
				height: 20px;
			}
			.rad .box label {
				font-size: 18px;
			}
			.box-l {
				width: 650px;
				margin: 20px auto;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				align-content: space-between;
				height: 200px;
				margin-bottom: 50px;
			}
			.box-l .box-s {
				display: flex;
				align-items: center;
			}
			.box-l .box-s label {
				padding:0 0 0 70px;
				width:270px;
			}
			
			.btn{
				display: flex;
				justify-content: center;
				align-items:center;
				width:300px;
				margin:150px auto;
			}
			.btn button {
				border: none;
				padding: 20px 30px;
				background-color: #1787e0;
				color: white;
				font-size: 18px;
				font-weight: bold;
				cursor: pointer;
				transition: 0.3s;
				width:120px;
				
			}
			.btn button:hover {
				background-color: #2196f3;
			}

			table {
				width: 100%;
				border: 1px solid #777;
				margin: 100px 0;
			}
			table th {
				background-color: #1787e0;
				border: 3px solid #eee;
				padding: 20px 40px;
				color: white;
				font-size: 20px;
			}
			table td {
				background-color: #fafafa;
				transition: 0.3s;
				font-size: 16px;
				border: 1px solid #ccc;
				text-align: center;
				padding: 20px 30px;
			}
			.cb{
				width: 100%;
				 margin : 20px 0;

			}
			.cb .box{
				width:300px;
				display:flex;
				justify-content: space-between;
				margin:10px;
				
			}
			.cb .box input{
				width: 20px;
				height: 20px;
				
			}
			
		</style>
		<title>Sadat Academy</title>
	</head>
	<body>
		<!-- php code -->
<?php
$host='localhost';
$user='root';
$pass='';
$db='students';
$con= mysqli_connect($host,$user,$pass,$db);
$res= mysqli_query($con,"select * from students");

#vars
$id='';
$name='';
$grade='';
$subject1	='';
$subject2	='';
$subject3	='';
$subject4	='';
$groups = '';
$Email = '';
$firstname = '';
$lastname= '';
$password = '';

if(isset($_POST['id'])){
  $id=$_POST['id'];
}
if(isset($_POST['name'])){
  $name=$_POST['name'];
}
if(isset($_POST['grade'])){
  $grade=$_POST['grade'];
}
if(isset($_POST['grade-1'])){
  $subject1=$_POST['grade-1'];
}
if(isset($_POST['grade-2'])){
  $subject2=$_POST['grade-2'];
}
if(isset($_POST['grade-3'])){
  $subject3=$_POST['grade-3'];
}
if(isset($_POST['grade-4'])){
  $subject4=$_POST['grade-4'];
}
if(isset($_POST['groups'])){
  $groups=$_POST['groups'];
}
if(isset($_POST['E-mail'])){
	$groups=$_POST['E-mail'];
  }
  if(isset($_POST['first name'])){
	$groups=$_POST['first name'];
  }
  if(isset($_POST['last name'])){
	$groups=$_POST['last name'];
  }
  if(isset($_POST['password'])){
	$groups=$_POST['password'];
  }
#add
$sqls='';
if(isset($_POST['add'])){
  $sqls="insert into students values($id,'$name','$grade','$subject1','$subject2','$subject3','$subject4','$groups' ,')";
  mysqli_query($con,$sqls);
  header("location: academy.php");
}
?>
		<!-- start logo & links -->
		<div class="container">
			<div class="header">
				<div class="logo">
					<img src="project_files/imgs/sams_logo (2).png" alt="" />
				</div>
				<div class="links" dir="rtl">
					<div class="link">
						<a href="project_files/index.html">الصفحة الرئيسية</a>
					</div>
					<div class="link">
						<a href="project_files/login.html">تسجيل الدخول</a>
					</div>
					<div class="link active">
						<a href="academy.php">الارشاد الاكاديمي</a>
					</div>
					<div class="link">
						<a href="project_files/contact.html">اتصل بنا</a>
					</div>
				</div>
			</div>
		</div>
		<!-- start regest -->
		<div class="container">
			<h2 class="special-heading">تسجيل البيانات و المواد</h2>
			<form action="" method="POST">
				<div class="text">
					<div class="box" dir="rtl">
						<label for="">الاسم : </label>
						<input type="text" name="name" id="name" required/>
					</div>
					<div class="box" dir="rtl">
						<label for="">الرقم التسلسلي : </label>
						<input type="text" name="id" id="id" required/>
					</div>
					<div class="box" dir="rtl">
						<label for="">البريد الالكتروني : </label>
						<input type="email" name="email" id="email" required/>
					</div>
				</div>
				<!-- grade -->
				<p dir="rtl">الصف :</p>
				<div class="rad" dir="rtl">
					<div class="box">
						<label for="r1">الاول : </label>
						<input type="radio" name="grade" value="الاول" onclick="firstCheck();" id="firstChecked"/>
					</div>
					<div class="box">
						<label for="r2">الثاني : </label>
						<input type="radio" name="grade" value="الثاني" onclick="firstCheck();" id="secondChecked"/>
					</div>
					<div class="box">
						<label for="r3">الثالث : </label>
						<input type="radio" name="grade" value="الثالث" id="r3" />
					</div>
					<div class="box">
						<label for="r4">الرابع : </label>
						<input type="radio" name="grade" value="الرابع" id="r4" />
					</div>
				</div>
				<!-- subjects -->
				<div class="box-l" id="YesfirstChecked">
					<div class="box-s" dir="rtl">
						<label for="g1">المواد الاختيارية للصف الاول : </label>
						<select name="grade-1" id="g1">
							<option value="sub1-g1">sub1-g1</option>
							<option value="sub1-g2">sub1-g2</option>
							<option value="sub1-g3">sub1-g3</option>
							<option value="sub1-g4">sub1-g4</option>
						</select>
                </div>
<div class="cb" dir="rtl" id="YesfirstChecked">
<label for="g2">المواد الاساسية للصف الاول : </label>
	<div class="box">
		<label for="c1">محاسبة</label>
		<input type="checkbox" id="c1" name="subject" value="محاسبة">
</div>
<div class="box">
		<label for="c2">ادارة موارد بشرية</label>
		<input type="checkbox" id="c2" name="subject[]" value="ادارة موارد بشرية">
</div>
<div class="box">
		<label for="c3">IT</label>
		<input type="checkbox" id="c3" name="subject[]" value="IT">
</div>
<div class="box">
		<label for="c4">انجليزى</label>
		<input type="checkbox" id="c4" name="subject[]" value="انجليزى">
</div>
<div class="box">
		<label for="c5">رياضيات</label>
		<input type="checkbox" id="c5" name="subject[]" value="رياضيات">
</div>
<div class="box">
		<label for="c6">تسويق</label>
		<input type="checkbox" id="c6" name="subject[]" value="تسويق">
</div>
</div>




<!--<div class="cb2" dir="rtl">
<label for="g2">المواد الاساسية للصف الثانى : </label>
	<div class="box">
		<label for="c1">محاسبة</label>
		<input type="checkbox" id="c1" name="subject" value="محاسبة">
</div>
<div class="box">
		<label for="c2">ادارة موارد بشرية</label>
		<input type="checkbox" id="c2" name="subject[]" value="ادارة موارد بشرية">
</div>
<div class="box">
		<label for="c3">IT</label>
		<input type="checkbox" id="c3" name="subject[]" value="IT">
</div>
<div class="box">
		<label for="c4">انجليزى</label>
		<input type="checkbox" id="c4" name="subject[]" value="انجليزى">
</div>
<div class="box">
		<label for="c5">رياضيات</label>
		<input type="checkbox" id="c5" name="subject[]" value="رياضيات">
</div>
<div class="box">
		<label for="c6">تسويق</label>
		<input type="checkbox" id="c6" name="subject[]" value="تسويق">
</div>
</div>-->

<div class="box-s" dir="rtl">
						<label for="g2">المواد الاختيارية للصف الثاني : </label>
						<select name="grade-2" id="g2">
							<option value="sub2-g1">sub2-g1</option>
							<option value="sub2-g2">sub2-g2</option>
							<option value="sub2-g3">sub2-g3</option>
							<option value="sub2-g4">sub2-g4</option>
							<option selected value="none">none of the above</option>
						</select>
					</div>
				
</div>
					<!--<div class="box-s" dir="rtl">
						<label for="g3">المواد الاختيارية للصف الثالث : </label>
						<select name="grade-3" id="g3">
							<option value="sub3-g1">sub3-g1</option>
							<option value="sub3-g2">sub3-g2</option>
							<option value="sub3-g3">sub3-g3</option>
							<option value="sub3-g4">sub3-g4</option>
							<option selected value="none">none of the above</option>
						</select>
					</div>
					<div class="box-s" dir="rtl">
						<label for="g4">المواد الاختيارية للصف الرابع :</label>
						<select name="grade-4" id="g4">
							<option value="sub4-g1">sub4-g1</option>
							<option value="sub4-g2">sub4-g2</option>
							<option value="sub4-g3">sub4-g3</option>
							<option value="sub4-g4">sub4-g4</option>
							<option selected value="none">none of the above</option>
						</select>
					</div>-->
							

					<!--<div class="box-s" dir="rtl">
						<label for="g5">المجموعات المتاحة : </label>
						<select name="groups" id="g5">
							<option value="group-one">group-one</option>
							<option value="group-two">group-two</option>
							<option value="group-three">group-three</option>
						</select>
					</div>
				</div>-->
				<!--<div class="box-s" dir="rtl">
						<label for="g5">اختيار القسم  : </label>
						<select name="groups" id="g5">
							<option value="عام">عام</option>
							<option value="IT">IT</option>
</select>
</div>-->

				<div class="btn" dir="rtl">
					<button name="add">تسجيل</button>
				</div>
			</form>
		</div>
		<h2 class="special-heading">بيانات تسجيل الطلاب</h2>
		<!-- SHOW DATA -->
			<table id="tbl" dir="rtl">
				<tr>
					<th>الرقم التسلسلي</th>
					<th>اسم الطالب</th>
					<th>الصف</th>
					<th>المادة الاولى</th>
					<th>المادة الثانية</th>
					<th>المادة الثالثة</th>
					<th>المادة الرابعة</th>
					<th>المجموعة</th>
				</tr>
				<?php
				  while ($row = mysqli_fetch_array($res)){
						echo "<tr>";
						echo "<td>".$row['id']."</td>";
						echo "<td>".$row['name']."</td>";
						echo "<td>".$row['grade']."</td>";
						echo "<td>".$row['subject1']."</td>";
						echo "<td>".$row['subject2']."</td>";
						echo "<td>".$row['subject3']."</td>";
						echo "<td>".$row['subject4']."</td>";
						echo "<td>".$row['groups']."</td>";
						echo "<td>".$row['E-mail']."</td>";
						echo "<td>".$row['first name']."</td>";
						echo "<td>".$row['last name']."</td>";
						echo "<td>".$row['password']."</td>";
						echo "</tr>";
					}
				?>
			</table>
		<div class="footer">
			&copy; 2023 All Right Reseved & MADE BY Sadat Academy
		</div>
	</body>
</html>

<script type="text/javascript">
window.onload = function(){
	document.getElementById('YesfirstChecked').style.display = 'none';
}
    function firstCheck(){
		if (document.getElementById("firstChecked").checked){
			document.getElementById('YesfirstChecked').style.display = 'block';
		}
		else{
			document.getElementById('YesfirstChecked').style.display = 'none';
		}
		if (document.getElementById("secondChecked").checked){
			document.getElementById('YesfirstChecked').style.display = 'none';
		}
	}
</script>










