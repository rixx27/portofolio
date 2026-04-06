<div class="h-full bg-gray-800 text-white">
    <ul class="space-y-4">
<li>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-700 rounded">
                <i class="fas fa-tachometer-alt text-white-400"></i>
                Dashboard
            </a>
        </li>
<li>
            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-700 rounded">
                <i class="fas fa-user-edit text-white-400"></i>
                Edit Profile
            </a>
        </li>
<li>
            <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-700 rounded">
                <i class="fas fa-project-diagram text-white-400"></i>
                Projects
            </a>
        </li>
<li>
            <a href="{{ route('admin.skills.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-700 rounded">
                <i class="fas fa-star text-white-400"></i>
                Skills
            </a>
        </li>
        <li>
            <a href="{{ route('admin.educations.index') }}" class="block px-4 py-2 hover:bg-gray-700 rounded">
                <i class="fas fa-school text-white-400"></i>
                Education
            </a>
        </li>
<li>
            <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-gray-700 rounded">
                <i class="fas fa-link text-white-400"></i>
                Contact Links
            </a>
        </li>
    </ul>
</div>