@extends('layouts.app')

@section('title', 'รายการงาน - Assignment')

@section('content')
<div class="bg-white rounded-lg shadow-md p-8">
    <div class="flex justify-between items-center border-b pb-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">รายการงานของรายวิชา (Assignments)</h1>
            <p class="text-gray-500 text-sm mt-1">สรุปงานที่ได้รับมอบหมายและสถานะการส่งงาน</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-emerald-50 text-emerald-900 border-b border-emerald-200">
                    <th class="py-3 px-4 font-semibold">ลำดับ</th>
                    <th class="py-3 px-4 font-semibold">ชื่องาน / หัวข้อ</th>
                    <th class="py-3 px-4 font-semibold">รายละเอียด</th>
                    <th class="py-3 px-4 font-semibold">กำหนดส่ง</th>
                    <th class="py-3 px-4 font-semibold text-center">สถานะ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 font-medium">1</td>
                    <td class="py-3 px-4 font-semibold text-gray-800">Assignment 1: พื้นฐานระบบพิกัดและแผนที่</td>
                    <td class="py-3 px-4 text-gray-600">ศึกษาความแตกต่างของระบบพิกัดทางภูมิศาสตร์ (Geographic) และระบบพิกัดฉาก (UTM)</td>
                    <td class="py-3 px-4 text-gray-600">สัปดาห์ที่ 2</td>
                    <td class="py-3 px-4 text-center">
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded">ส่งแล้ว</span>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 font-medium">2</td>
                    <td class="py-3 px-4 font-semibold text-gray-800">Assignment 2: การสร้างข้อมูล Vector ด้วย QGIS</td>
                    <td class="py-3 px-4 text-gray-600">นำเข้าภาพถ่ายดาวเทียมและทำการ Digitizing ข้อมูลจุด เส้น และรูปปิด</td>
                    <td class="py-3 px-4 text-gray-600">สัปดาห์ที่ 4</td>
                    <td class="py-3 px-4 text-center">
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded">ส่งแล้ว</span>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 font-medium">3</td>
                    <td class="py-3 px-4 font-semibold text-gray-800">Assignment 3: การสร้างเลย์เอาท์เว็บด้วย Blade Template</td>
                    <td class="py-3 px-4 text-gray-600">สร้างโครงสร้างเว็บรายวิชาประกอบด้วยหน้า GIS, Bio และ Assignment</td>
                    <td class="py-3 px-4 text-gray-600">สัปดาห์ที่ 6</td>
                    <td class="py-3 px-4 text-center">
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-1 rounded">กำลังดำเนินการ</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection