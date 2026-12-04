<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Member as MemberModel;

class Members extends Component
{
    public $name, $email, $contact;

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:members,email',
            'contact' => 'nullable',
        ]);

        MemberModel::create([
            'name' => $this->name,
            'email' => $this->email,
            'contact' => $this->contact,
        ]);

        $this->reset(['name', 'email', 'contact']);
        session()->flash('success', 'Member added!');
    }

    public function delete($id)
    {
        MemberModel::findOrFail($id)->delete();
        session()->flash('success', 'Member deleted!');
    }

    public function render()
    {
        return view('livewire.members', [
            'members' => MemberModel::latest()->get(),
        ]);
    }
}