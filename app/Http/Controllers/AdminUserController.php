<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
	public function __construct()
	{
		$this->middleware(['auth', 'admin']);
	}

	public function index(Request $request)
	{
		$query = User::query();

		if ($request->filled('search')) {
			$search = $request->search;
			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
					->orWhere('email', 'like', "%{$search}%");
			});
		}

		if ($request->filled('role')) {
			$query->where('role', $request->role);
		}

		$users = $query->latest()->paginate(10)->withQueryString();
		return view('admin.users.index', compact('users'));
	}

	public function create()
	{
		return view('admin.users.create');
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|email|unique:users,email',
			'password' => 'required|string|min:6|confirmed',
			'role' => 'required|in:admin,moderator,user',
		]);

		$validated['password'] = bcrypt($validated['password']);
		User::create($validated);

		return redirect()->route('admin.users.index')->with('success', 'Tạo người dùng thành công');
	}

	public function edit(User $user)
	{
		return view('admin.users.edit', compact('user'));
	}

	public function update(Request $request, User $user)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|email|unique:users,email,' . $user->id,
			'password' => 'nullable|string|min:6|confirmed',
			'role' => 'required|in:admin,moderator,user',
		]);

		if (!empty($validated['password'])) {
			$validated['password'] = bcrypt($validated['password']);
		} else {
			unset($validated['password']);
		}

		$user->update($validated);
		return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công');
	}

	public function destroy(User $user)
	{
		if (auth()->id() === $user->id) {
			return back()->with('error', 'Không thể xóa chính mình');
		}
		$user->delete();
		return redirect()->route('admin.users.index')->with('success', 'Xóa người dùng thành công');
	}
}
