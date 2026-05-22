@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Enterprise Queue Monitor</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-blue-500">
                <div class="px-4 py-5 sm:p-6">
                    <dt class="text-sm font-medium text-gray-500 truncate">Pending Jobs (Redis estimate)</dt>
                    <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ $pendingJobs ?? 'N/A' }}</dd>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-red-500">
                <div class="px-4 py-5 sm:p-6">
                    <dt class="text-sm font-medium text-gray-500 truncate">Failed Jobs</dt>
                    <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ $failedJobs ?? 0 }}</dd>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-green-500">
                <div class="px-4 py-5 sm:p-6">
                    <dt class="text-sm font-medium text-gray-500 truncate">Queue Health</dt>
                    <dd class="mt-1 text-3xl font-semibold text-gray-900">
                        @if(($failedJobs ?? 0) > 50)
                            <span class="text-red-600">Critical</span>
                        @else
                            <span class="text-green-600">Healthy</span>
                        @endif
                    </dd>
                </div>
            </div>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Failed Jobs</h3>
            </div>
            <ul class="divide-y divide-gray-200">
                @forelse($failedJobList ?? [] as $job)
                <li>
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-indigo-600 truncate">{{ $job->queue }}</p>
                            <div class="ml-2 flex-shrink-0 flex">
                                <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Failed
                                </p>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    {{ Str::limit($job->exception, 100) }}
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                <p>Failed at <time datetime="{{ $job->failed_at }}">{{ $job->failed_at }}</time></p>
                            </div>
                        </div>
                    </div>
                </li>
                @empty
                <li>
                    <div class="px-4 py-4 sm:px-6 text-sm text-gray-500 text-center">
                        No failed jobs found.
                    </div>
                </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
