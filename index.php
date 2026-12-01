<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>เเบบลงทะเบียนสวัดดิการเเห่งรัฐ</title>
</head>
<body>
	<h1>เเบบฟอร์มการลงทะเบียนสวัดดิการเเห่งรัฐ</h1>
	<form action="#!" >
		<div>
			<lable for="firstname">ชื่อ ; </lable>
			<input type="text" name="firstname">
			
			<lable for="lastname">นามสกุล ; </lable>
			<input type="text" name="lastname">
		</div> <br>
		
		
		<lable for="birthday">วัน/เดือน/ปี เกิด ;  </lable>
		<input type="date" name="birthday"> <br> <p>
		
		<lable for="age">อายุ ; </lable> 
		<input type="number" maxlength="150" name="age">
		<br> <p>
		
		<lable for="email">อีเมล ; </lable>
		<input type="email" name="email"> 
		<br> <p>
		
		<lable for="courses">วิชาที่นักเรียนชอบมากที่สุด อย่างน้อย 2 วิชา; </lable>
		
		<div>
			<input type="checkbox" name="c1" value="คณิต">
			<lable for="c1">คณิต </lable>
		</div>
		
		<div>
			<input type="checkbox" name="c2" value="วิทย์">
			<lable for="c2">วิทย์ </lable>
		</div>
		
		<div>
			<input type="checkbox" name="c3" value="อังกฤษ">
			<lable for="c3">อังกฤษ </lable>
		</div>
		
		<div>
			<input type="checkbox" name="c4" value="ไทย">
			<lable for="c4">ไทย </lable>
		</div>
		
		<div>
			<input type="checkbox" name="c5" value="สังคม">
			<lable for="c5">สังคม </lable>
		</div>
		
		<br>
		
		<lable for="status">สถานะภาพปัจจุบัน ; </lable>
		
		<input type="radio" name="s" value="โสด">
		<lable for="s">โสด </lable>

		<input type="radio" name="s" value="มีผัวเเล้ว">
		<lable for="s">มีผัวเเล้ว </lable>



		<input type="radio" name="s" value="มีเมียเเล้ว">
		<lable for="s">มีเมียเเล้ว </lable>

		<br>
		
		<div>
			<lable for="remark">หมายเหตุ ; </lable> <br>
			<textarea rows="5" cols="100" name="remark"></textarea>
		</div>
		
		<div>
			<button type="reset">ยกเลิก</button>
			<button type="submit">บันทึก</button>
		</div>
	</form>
</body>
</html>