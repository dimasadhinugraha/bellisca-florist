@extends('admin.layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div id="messageDetail">
    <div class="mb-4">
        <p class="text-sm text-gray-600">Dari:</p>
        <p class="text-lg font-bold">{{ $message->name }}</p>
    </div>
    <div class="mb-4">
        <p class="text-sm text-gray-600">Email:</p>
        <p class="text-lg">{{ $message->email }}</p>
    </div>
    <div class="mb-4">
        <p class="text-sm text-gray-600">Tanggal:</p>
        <p class="text-lg">{{ $message->created_at->format('d M Y, H:i') }}</p>
    </div>
    <div class="mb-4">
        <p class="text-sm text-gray-600">Pesan:</p>
        <div class="bg-gray-50 p-4 rounded-lg mt-2">
            <p class="text-gray-800 whitespace-pre-wrap">{{ $message->message }}</p>
        </div>
    </div>
    <div class="flex gap-2 justify-end">
        <a href="mailto:{{ $message->email }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-reply mr-2"></i> Balas via Email
        </a>
    </div>
</div>
@endsection
