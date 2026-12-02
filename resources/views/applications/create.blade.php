<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Application | JobTrack</title>
</head>
<body>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <h1>Add Job Application</h1>

    <a href="{{ route('applications.index') }}">Back to Applications</a>

    <hr>

    <form action="{{ route('applications.store') }}" method="POST">
        @csrf

        <h3>Company Information</h3>

        <div>
            <label for="company_option">Company</label>

            <select name="company_option" id="company_option" required>
                <option value="existing"
                    {{ old('company_option', 'existing') === 'existing' ? 'selected' : '' }}>
                    Select Existing Company
                </option>

                <option value="new"
                    {{ old('company_option') === 'new' ? 'selected' : '' }}>
                    Add New Company
                </option>
            </select>
        </div>

        <br>

        <div id="existing-company-section">
            <label for="company_id">Select Company</label>

            <select name="company_id" id="company_id">
                <option value="">-- Select Company --</option>

                @foreach($companies as $company)
                    <option value="{{ $company->id }}"
                        {{ old('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>

            @error('company_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div id="new-company-section" style="display: none;">

            <label for="company_name">Company Name</label>
            <input
                type="text"
                name="company_name"
                id="company_name"
                value="{{ old('company_name') }}"
            >

            @error('company_name')
                <p>{{ $message }}</p>
            @enderror

            <br><br>

            <label for="company_website">Company Website</label>
            <input
                type="url"
                name="company_website"
                id="company_website"
                value="{{ old('company_website') }}"
            >

            @error('company_website')
                <p>{{ $message }}</p>
            @enderror

            <br><br>

            <label for="company_email">Company Email</label>
            <input
                type="email"
                name="company_email"
                id="company_email"
                value="{{ old('company_email') }}"
            >

            @error('company_email')
                <p>{{ $message }}</p>
            @enderror

            <br><br>

            <label for="company_description">Company Description</label>
            <textarea name="company_description" id="company_description">{{ old('company_description') }}</textarea>

            @error('company_description')
                <p>{{ $message }}</p>
            @enderror

        </div>

        <hr>

        <h3>Job Information</h3>

        <div>
            <label for="job_title">Job Title</label>
            <input
                type="text"
                name="job_title"
                id="job_title"
                value="{{ old('job_title') }}"
                required
            >

            @error('job_title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="job_description">Job Description</label>
            <textarea name="job_description" id="job_description">{{ old('job_description') }}</textarea>

            @error('job_description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="employment_type">Employment Type</label>
            <select name="employment_type" id="employment_type">
                <option value="Not Specified">-- Not Specified --</option>
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Contract">Contract</option>
                <option value="Internship">Internship</option>
                <option value="Freelance">Freelance</option>
                <option value="Temporary">Temporary</option>
            </select>
        </div>

        <br>

        <div>
            <label for="work_setup">Work Setup</label>
            <select name="work_setup" id="work_setup">
                <option value="Not Specified">-- Not Specified --</option>
                <option value="On-site">On-site</option>
                <option value="Hybrid">Hybrid</option>
                <option value="Remote">Remote</option>
            </select>
        </div>

        <br>

        <div>
            <label for="salary_min">Minimum Salary</label>
            <input type="number" name="salary_min" id="salary_min" min="0" step="0.01">
        </div>

        <br>

        <div>
            <label for="salary_max">Maximum Salary</label>
            <input type="number" name="salary_max" id="salary_max" min="0" step="0.01">
        </div>

        <br>

        <div>
            <label for="job_url">Job Posting URL</label>
            <input type="url" name="job_url" id="job_url">
        </div>

        <br>

        <div>
            <label for="status">Application Status</label>

            <select name="status" id="status" required>
                <option value="" disabled>-- Select Status --</option>
                <option value="Saved"
                    {{ old('status', 'Saved') === 'Saved' ? 'selected' : '' }}>
                    Saved
                </option>

                <option value="Applied"
                    {{ old('status') === 'Applied' ? 'selected' : '' }}>
                    Applied
                </option>

                <option value="Interviewing"
                    {{ old('status') === 'Interviewing' ? 'selected' : '' }}>
                    Interviewing
                </option>

                <option value="Assessment"
                    {{ old('status') === 'Assessment' ? 'selected' : '' }}>
                    Assessment
                </option>

                <option value="Waiting for Feedback"
                    {{ old('status') === 'Waiting for Feedback' ? 'selected' : '' }}>
                    Waiting for Feedback
                </option>

                <option value="Offered"
                    {{ old('status') === 'Offered' ? 'selected' : '' }}>
                    Offered
                </option>

                <option value="Hired"
                    {{ old('status') === 'Hired' ? 'selected' : '' }}>
                    Hired
                </option>

                <option value="Rejected"
                    {{ old('status') === 'Rejected' ? 'selected' : '' }}>
                    Rejected
                </option>

                <option value="Withdrawn"
                    {{ old('status') === 'Withdrawn' ? 'selected' : '' }}>
                    Withdrawn
                </option>
            </select>

            @error('status')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>
        <div>
            <label for="applied_at">Date Applied</label>
            <input type="date" name="applied_at" id="applied_at">
        </div>

        <br>

        <div>
            <label for="next_follow_up_at">Next Follow-up Date</label>
            <input type="date" name="next_follow_up_at" id="next_follow_up_at">
        </div>

        <br>

        <button type="submit">Save Application</button>

    </form>

    <script>
        const companyOption = document.getElementById('company_option');
        const existingSection = document.getElementById('existing-company-section');
        const newSection = document.getElementById('new-company-section');

        function toggleCompanyFields() {
            const isNew = companyOption.value === 'new';

            existingSection.style.display = isNew ? 'none' : 'block';
            newSection.style.display = isNew ? 'block' : 'none';
        }

        companyOption.addEventListener('change', toggleCompanyFields);

        toggleCompanyFields();
    </script>

</body>
</html>