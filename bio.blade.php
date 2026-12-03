@extends('layouts.app')

@section('title', 'ประวัติผู้จัดทำ - Bio')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 px-8 py-6 text-white">
        <h1 class="text-2xl font-bold">ประวัติผู้จัดทำ (Developer Bio)</h1>
        <p class="text-emerald-100 text-sm mt-1">ข้อมูลนักศึกษาผู้พัฒนาเว็บไซต์รายวิชาภูมิสารสนเทศ</p>
    </div>

    <div class="p-8">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 pb-6 border-b border-gray-200">
            <div class="w-24 h-24 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl font-bold shrink-0 border-2 border-emerald-500">
                ตศ
            </div>
            <div class="text-center sm:text-left">
                <h2 class="text-2xl font-bold text-gray-800">นายเตย์ศิษย์ โศภิษฐ์สิทธิกุล</h2>
                <p class="text-emerald-600 font-medium mt-1">รหัสนักศึกษา: 6814931006</p>
                <div class="mt-3 flex flex-wrap justify-center sm:justify-start gap-2">
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">
                        คณะวิทยาการคอมพิวเตอร์
                    </span>
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-medium rounded-full">
                        สาขาวิชาภูมิสารสนเทศ (GIS)
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="p-4 bg-gray-50 rounded-lg">
                <span class="text-gray-500 block">ชื่อ - นามสกุล</span>
                <span class="font-semibold text-gray-800 text-base">นายเตย์ศิษย์ โศภิษฐ์สิทธิกุล</span>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <span class="text-gray-500 block">รหัสนักศึกษา</span>
                <span class="font-semibold text-gray-800 text-base">6814931006</span>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <span class="text-gray-500 block">คณะ</span>
                <span class="font-semibold text-gray-800 text-base">คณะวิทยาการคอมพิวเตอร์</span>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <span class="text-gray-500 block">สาขาวิชา</span>
                <span class="font-semibold text-gray-800 text-base">ภูมิสารสนเทศ</span>
            </div>
        </div>
    </div>
</div>
@endsection