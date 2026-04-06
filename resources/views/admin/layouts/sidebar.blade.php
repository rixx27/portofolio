<div class="h-full bg-gray-800 text-white">
    <ul class="space-y-4">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                Edit Profile
            </a>
        </li>
        <li>
            <a href="{{ route('admin.projects.index') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                Projects
            </a>
        </li>
        <li>
            <a href="{{ route('admin.skills.index') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                Skills
            </a>
        </li>
        <li>
            <a href="{{ route('admin.educations.index') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                Education
            </a>
        </li>
        <li>
            <a href="{{ route('admin.contacts.index') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                Contact Links
            </a>
        </li>
    </ul>
</div>