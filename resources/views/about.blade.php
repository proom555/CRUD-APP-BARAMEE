@extends('layout')

@section('content')
    <h1>About CRUD Application</h1>
    <h5>ระบCRUD Application เป็นระบบสำหรับจัดการข้อมูล โดยผู้ใช้สามารถเพิ่มแสดง แก้ไข และลบข้อมูล</h5>
    <hr></hr>
    <h3>CRUD คืออะไร?</h3>
    <li><strong>Create</strong> - เพิ่มข้อมูล</li>
    <li><strong>Read</strong> - แสดงข้อมูล</li>
    <li><strong>Update</strong> - แก้ไขข้อมูล</li>
    <li><strong>Delete</strong> - ลบข้อมูล</li>
    <h3>Technology</h3>
    <h6>Laravel, PHP, MySQL, Blade, HTML และ CSS</h6>
    <h3>Developer</h3>
    <h6>ชื่อ-นามสกุล:นายบารมี มีทองหลาง</h6>
    <h6>รหัสนักศึกษา:68319010012</h6>
    <a href ="{{ route('index') }}" class="btn btn-secondary">Back</a>
@endsection