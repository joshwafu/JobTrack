<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details | JobTrack</title>
</head>
<body>

    <a href="{{ route('applications.index') }}">Back to Applications</a>

    <h1>{{ $application->job_title }}</h1>

    <h3>{{ $application->company->company_name }}</h3>

    <hr>

    <h2>Application Information</h2>

    <p>
        <strong>Status:</strong>
        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
    </p>

    <p>
        <strong>Employment Type:</strong>
        {{ $application->employment_type ?? 'Not Specified' }}
    </p>

    <p>
        <strong>Work Setup:</strong>
        {{ $application->work_setup ?? 'Not Specified' }}
    </p>

    <p>
        <strong>Date Applied:</strong>
        {{ $application->applied_at?->format('M d, Y') ?? 'Not Specified' }}
    </p>

    <p>
        <strong>Next Follow-up:</strong>
        {{ $application->next_follow_up_at?->format('M d, Y') ?? 'Not Specified' }}
    </p>

    <hr>

    <h2>Salary Information</h2>

    <p>
        <strong>Minimum Salary:</strong>
        {{ $application->salary_min !== null ? number_format((float) $application->salary_min, 2) : 'Not Specified' }}
    </p>

    <p>
        <strong>Maximum Salary:</strong>
        {{ $application->salary_max !== null ? number_format((float) $application->salary_max, 2) : 'Not Specified' }}
    </p>

    <hr>

    <h2>Job Description</h2>

    <p>
        {{ $application->job_description ?: 'No description provided.' }}
    </p>

    <p>
        <strong>Job Posting:</strong>

        @if($application->job_url)
            <a href="{{ $application->job_url }}" target="_blank" rel="noopener noreferrer">
                View Job Posting
            </a>
        @else
            Not Specified
        @endif
    </p>

    <hr>

    <h2>Company Information</h2>

    <p>
        <strong>Website:</strong>
        {{ $application->company->company_website ?? 'Not Specified' }}
    </p>

    <p>
        <strong>Email:</strong>
        {{ $application->company->company_email ?? 'Not Specified' }}
    </p>

    <p>
        <strong>Description:</strong>
        {{ $application->company->company_description ?? 'Not Specified' }}
    </p>

    <hr>

    <p>
        <strong>Created:</strong>
        {{ $application->created_at->format('M d, Y h:i A') }}
    </p>

    <p>
        <strong>Last Updated:</strong>
        {{ $application->updated_at->format('M d, Y h:i A') }}
    </p>

</body>
</html>