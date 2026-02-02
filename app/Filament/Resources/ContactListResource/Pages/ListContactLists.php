<?php

namespace App\Filament\Resources\ContactListResource\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\ContactListResource;
use App\Models\ContactGroup;
use App\Models\ContactList;
use App\Models\User;
use Filament\Pages\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Hash;

class ListContactLists extends ListRecords
{
    protected static string $resource = ContactListResource::class;

    protected static string $view = 'pages.contact-list.list-records';

    protected function shouldPersistTableFiltersInSession(): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->modalWidth('full')->mutateFormDataUsing(function (array $data): array {
                $groupId = $data['group_id'];

                $contact_group_prefix = ContactGroup::whereId($groupId)->first();

                $prefix = $contact_group_prefix->prefix;
                $contact_last_id = ContactList::whereGroupId($groupId)->orderByDesc('id')->first('unique_id');
                $contact_id_tmp = collect($contact_last_id)->count() > 0 && $contact_last_id->unique_id != "" ? substr($contact_last_id->unique_id,
                    strlen($prefix)) : "0000";
                $unique_id = $prefix . sprintf('%05d', intval($contact_id_tmp) + 1);
                $role = null;

                if ($groupId == '1')
                {
                    $role = 'Client';
                }
                elseif ($groupId == '2')
                {
                    $role = 'Agent';
                }
                elseif ($groupId == '3')
                {
                    $role = UserRole::Agent;
                }
                $data['unique_id'] = $unique_id;

                if ($groupId == '1' or $groupId == '2')
                {
                    //insert into user table

                    $name = $data['name'];
                    $firstFour = substr($name, 0, 4);
                    $jumbled = strtolower(str_shuffle($firstFour));
                    $characters = collect(str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*'));
                    $code = $characters->random(4)->implode('');
                    $password = $jumbled . $code;
                    $user = new User();
                    $user->name = $data['name'];
                    $user->email = $data['email'];
                    $user->password = Hash::make($password);
                    $user->save();

                    $user->syncRoles($role);

                    $data['user_id'] = $user->id;
                }
                return $data;
            }),
        ];
    }

    public function emitTariffModal(ContactList $record): void
    {
        if($record->group_id === 1){
            $this->dispatch('openModal', component: 'contact-list.client-tariff', arguments: ['contactListId' => $record->id]);
        }
        if($record->group_id !== 1) {
            $this->dispatch('openModal', component: 'contact-list.hub-tariff', arguments: ['contactListId' => $record->id]);
        }
    }

    public function emitViewModal(ContactList $record): void
    {
            $this->dispatch('openModal', component: 'contact-list.contact-view', arguments: ['contactListId' => $record->id]);

    }

    public function emitCopyContact(ContactList $record): void
    {
        $contact_mail = (array)$record->first()->contact_email;
        array_push($contact_mail, optional($record)->first()->email, optional($record)->first()->client_pic_email, optional($record)->first()->account_pic_email);
        $email = implode(',', array_unique($contact_mail));

        $html = '<h5 class="text-2xl font-bold tracking-tight text-black-900 dark:text-white"><b>CONTACT:</b><br>';
        $html .= '<span class="text-2xl font-bold tracking-tight text-black-900 dark:text-white">'. $record->first()->name .'<br>'.
            optional($record)->first()->address.'<br><br><b>Email Address: </b>'. $email .'<br><b>Phone: </b>'. $record->first()->telephone_no .'</span></h5>';

        $this->dispatch('copyClipBoardSelected',['newName' => $html]);

    }

}
