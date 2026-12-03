@extends('layouts.app')

@section('title', 'แนะนำรายวิชา - GIS')

@section('content')
<div class="bg-white rounded-lg shadow-md p-8">
    <div class="border-b pb-4 mb-6">
        <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-3 py-1 rounded-full">ข้อมูลรายวิชา</span>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">ระบบสารสนเทศภูมิศาสตร์ (GIS)</h1>
        <p class="text-gray-500 mt-1">Geographic Information System</p>
    </div>

    <div class="space-y-4 text-gray-700 leading-relaxed">
        <h2 class="text-xl font-semibold text-emerald-700">คำอธิบายรายวิชา</h2>
        <p>
            ศึกษาหลักการพื้นฐานของระบบสารสนเทศภูมิศาสตร์ องค์ประกอบของระบบ GIS โครงสร้างข้อมูลเชิงพื้นที่ (Spatial Data) 
            และข้อมูลเชิงคุณลักษณะ (Attribute Data) การนำเข้าข้อมูล การจัดการฐานข้อมูล การวิเคราะห์ข้อมูลเชิงพื้นที่ 
            และการแสดงผลในรูปแบบแผนที่ดิจิทัล รวมถึงการประยุกต์ใช้ GIS ในงานด้านต่างๆ และการพัฒนาเว็บแผนที่ (Web GIS)
        </p>

        <h2 class="text-xl font-semibold text-emerald-700 pt-4">วัตถุประสงค์การเรียนรู้</h2>
        <ul class="list-disc list-inside space-y-2 ml-2">
            <li>เข้าใจแนวคิดและทฤษฎีพื้นฐานของระบบสารสนเทศภูมิศาสตร์</li>
            <li>สามารถใช้งานซอฟต์แวร์ด้าน GIS เพื่อจัดทำและวิเคราะห์ข้อมูลเชิงพื้นที่ได้</li>
            <li>สามารถออกแบบและพัฒนาเว็บแอปพลิเคชันเพื่อแสดงผลข้อมูลแผนที่ได้</li>
        </ul>
    </div>
</div>
@endsection