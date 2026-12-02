<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Application | JobTrack</title>
</head>
<body>

    <h1>Edit Job Application</h1>

    <a href="{{ route('applications.show', $application->id) }}">
        Back to Application Details
    </a>

    <hr>

    <form action="{{ route('applications.update', $application->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h3>Job Information</h3>

        <div>
            <label for="company_id">Company</label>
            <select name="company_id" id="company_id" required>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}"
                        {{ old('company_id', $application->company_id) == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>

            @error('company_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="job_title">Job Title</label>
            <input
                type="text"
                name="job_title"
                id="job_title"
                value="{{ old('job_title', $application->job_title) }}"
                required
            >
            @error('job_title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="job_description">Job Description</label>
            <textarea name="job_description" id="job_description">{{ old('job_description', $application->job_description) }}</textarea>
            @error('job_description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="employment_type">Employment Type</label>
            <select name="employment_type" id="employment_type">
                <option value="">Not Specified</option>
                @foreach(['Full-time', 'Part-time', 'Contract', 'Internship', 'Temporary', 'Not Specified'] as $type)
                    <option value="{{ $type }}"
                        {{ old('employment_type', $application->employment_type) === $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('employment_type')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="work_setup">Work Setup</label>
            <select name="work_setup" id="work_setup">
                <option value="">Not Specified</option>
                @foreach(['On-site', 'Hybrid', 'Remote'] as $setup)
                    <option value="{{ $setup }}"
                        {{ old('work_setup', $application->work_setup) === $setup ? 'selected' : '' }}>
                        {{ $setup }}
                    </option>
                @endforeach
            </select>
            @error('work_setup')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="salary_min">Minimum Salary</label>
            <input
                type="number"
                name="salary_min"
                id="salary_min"
                min="0"
                step="0.01"
                value="{{ old('salary_min', $application->salary_min) }}"
            >
            @error('salary_min')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="salary_max">Maximum Salary</label>
            <input
                type="number"
                name="salary_max"
                id="salary_max"
                min="0"
                step="0.01"
                value="{{ old('salary_max', $application->salary_max) }}"
            >
            @error('salary_max')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="job_url">Job Posting URL</label>
            <input
                type="url"
                name="job_url"
                id="job_url"
                value="{{ old('job_url', $application->job_url) }}"
            >
            @error('job_url')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="status">Application Status</label>
            <select name="status" id="status" required>
                @foreach([
                    'Saved',
                    'Applied',
                    'Screening',
                    'Interviewing',
                    'Assessment',
                    'Waiting for Feedback',
                    'Offered',
                    'Hired',
                    'Rejected',
                    'Withdrawn'
                ] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $application->status) === $status ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="applied_at">Date Applied</label>
            <input
                type="date"
                name="applied_at"
                id="applied_at"
                value="{{ old('applied_at', $application->applied_at?->format('Y-m-d')) }}"
            >
            @error('applied_at')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="next_follow_up_at">Next Follow-up Date</label>
            <input
                type="date"
                name="next_follow_up_at"
                id="next_follow_up_at"
                value="{{ old('next_follow_up_at', $application->next_follow_up_at?->format('Y-m-d')) }}"
            >
            @error('next_follow_up_at')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Update Application</button>

    </form>

</body>
</html>