@extends('layouts.admin')

@section('title', 'Notifikasi')
@section('page-title', 'Semua Notifikasi')

@section('content')
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold mb-4">Daftar Notifikasi</h2>

        @if($notifications->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($notifications as $notification)
                            <tr class="{{ !$notification->read ? 'bg-gray-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <a href="{{ $notification->url ?? '#' }}" class="hover:underline">{{ $notification->title }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $notification->message }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-primary-600">
                                    @if($notification->order)
                                        <a href="{{ route('admin.orders.show', $notification->order_id) }}" class="hover:underline">#{{ $notification->order->order_number }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $notification->created_at->diffForHumans() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                    @if($notification->read)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Dibaca</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum Dibaca</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $notifications->withQueryString()->links() }}
            </div>
        @else
            <p class="text-gray-600">Tidak ada notifikasi.</p>
        @endif
    </div>
@endsection
