<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company | JobTrack</title>
</head>
<body>

    <h1>Edit Company</h1>

    <a href="{{ route('companies.index') }}">Back to Companies</a>

    <hr>

    <form action="{{ route('companies.update', $company->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="company_name">Company Name</label>
            <input
                type="text"
                name="company_name"
                id="company_name"
                value="{{ old('company_name', $company->company_name) }}"
                required
            >

            @error('company_name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="company_website">Company Website</label>
            <input
                type="url"
                name="company_website"
                id="company_website"
                value="{{ old('company_website', $company->company_website) }}"
            >

            @error('company_website')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="company_email">Company Email</label>
            <input
                type="email"
                name="company_email"
                id="company_email"
                value="{{ old('company_email', $company->company_email) }}"
            >

            @error('company_email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="company_description">Description</label>
            <textarea
                name="company_description"
                id="company_description"
            >{{ old('company_description', $company->company_description) }}</textarea>

            @error('company_description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Update Company</button>

    </form>

</body>
</html>