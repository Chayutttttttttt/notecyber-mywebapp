<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Digital Youth Camp</title>
</head>
<body>
	<h1>ระบบลงทะเบียนและสำรวจความพร้อมเข้าร่วมค่ายเยาวชนดิจิทัล (Digital Youth Camp)</h1>
	<form action="#!" method="post">
		<div>
			<label for="title">คำนำหน้า : </label>
			<input type="radio" name="title" id="mr" value="นาย">
			<label for="mr">นาย</label>
			<input type="radio" name="title" id="ms" value="นาง">
			<label for="ms">นาง</label>
			<input type="radio" name="title" id="miss" value="นางสาว">
			<label for="miss">นางสาว</label>
		</div><br>

		<div>
			<label for="first_name">ชื่อ : </label>
			<input type="text" name="first_name" id="first_name">
		</div><br>
		
		<div>
			<label for="last_name">นามสกุล : </label>
			<input type="text" name="last_name" id="last_name">
		</div><br>
	

		<label for="email">อีเมล : </label>
		<input type="email" name="email" id="email"><br><br>

		<label for="phone">เบอร์โทรศัพท์ : </label>
		<input type="tel" name="phone" id="phone"><br><br>

		<label for="birthday">วันเดือนปีเกิด : </label>
		<input type="date" name="birthday" id="birthday"><br><br>

		<label for="month">เดือนที่สะดวกเข้าร่วมกิจกรรม : </label>
		<input type="month" name="month" id="month"><br><br>

		<label for="time">เวลาที่สะดวกให้เจ้าหน้าที่ติดต่อกลับ : </label>
		<input type="time" name="time" id="time"><br><br>

		<label for="companions">จำนวนผู้ติดตาม/ผู้ปกครอง : </label>
		<input type="number" name="companions" id="companions" min="0"><br><br>

		<label for="grade">ระดับชั้นปัจจุบัน (เลือกได้ 1 ข้อ) : </label> <br>
		<input type="radio" name="grade" id="m4" value="ม.4">
		<label for="m4">ม.4</label>
		<input type="radio" name="grade" id="m5" value="ม.5">
		<label for="m5">ม.5</label>
		<input type="radio" name="grade" id="m6" value="ม.6">
		<label for="m6">ม.6</label><br><br>

		<label >ทักษะพื้นฐานที่มี (เลือกได้หลายข้อ) : </label> 
		<div>
			<input type="checkbox" name="c1" id="c1" value="HTML">
			<label for="c1">HTML</label>
		</div>
		<div>
			<input type="checkbox" name="c2" id="c2" value="CSS">
			<label for="c2">CSS</label>
		</div>
		<div>
			<input type="checkbox" name="c3" id="c3" value="JavaScript">
			<label for="c3">JavaScript</label>
		</div>
		<div>
			<input type="checkbox" name="c4" id="c4" value="Python">
			<label for="c4">Python</label>
		</div><br>

		<label for="course">เลือกสายการอบรมหลัก (เลือกได้ 1 รายการ) :</label> <br>
		<input type="radio" name="course" id="web" value="Web Development">
		<label for="web">กลุ่ม Web Development</label>
		<input type="radio" name="course" id="data" value="Data &amp; AI">
		<label for="data">กลุ่ม Data &amp; AI</label><br><br>

		<div>
			<label for="remark">แนะนำตัวเองและเหตุผลที่อยากเข้าค่าย : </label><br>
			<textarea rows="5" cols="100" name="remark" id="remark"></textarea>
		</div><br>

		<input type="checkbox" name="terms" id="terms" value="yes" required>
		<label for="terms">ยอมรับเงื่อนไขการสมัคร</label><br><br>

		<div>
			<button type="submit">ส่งใบสมัคร</button>
			<button type="reset">ล้างข้อมูลทั้งหมด</button>
		</div>
	</form>
</body>
</html>
