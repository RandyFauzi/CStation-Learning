<!-- TAB 4: USER & ROLE -->
<div x-show="tab === 'users'" x-cloak class="bg-white rounded-2xl p-6 border border-[#E9E4EF] overflow-x-auto">
    <h3 class="text-base font-extrabold text-[#201D29] mb-1">Manajemen Akun &amp; Role</h3>
    <p class="text-xs text-slate-500 mb-4">Role Admin &amp; Tutor hanya dapat diberikan melalui panel ini (tercatat di Audit Log).</p>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="border-b border-[#E9E4EF] text-slate-400 uppercase">
                <th class="py-2.5 px-3">Nama</th>
                <th class="py-2.5 px-3">Email</th>
                <th class="py-2.5 px-3">Role</th>
                <th class="py-2.5 px-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3EFFA]">
            @foreach($users as $u)
                <tr class="hover:bg-[#FAF8F5]/70">
                    <td class="py-3 px-3 font-bold text-[#201D29]">{{ $u->name }}</td>
                    <td class="py-3 px-3 text-slate-600">{{ $u->email }}</td>
                    <td class="py-3 px-3">
                        <form method="POST" action="{{ route('admin.users.role', $u->id) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $u->is_active ? 1 : 0 }}">
                            <select name="role" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-[#E9E4EF] bg-white font-bold">
                                <option value="student" @selected($u->role === 'student')>student</option>
                                <option value="tutor" @selected($u->role === 'tutor')>tutor</option>
                                <option value="admin" @selected($u->role === 'admin')>admin</option>
                            </select>
                        </form>
                    </td>
                    <td class="py-3 px-3">
                        <span class="px-2.5 py-0.5 rounded-full font-bold {{ $u->is_active ? 'bg-[#E0F4E5] text-[#166534]' : 'bg-red-50 text-red-700' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
