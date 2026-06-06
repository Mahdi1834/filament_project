<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;


class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('اطلاعات شخصی')

                    ->description('اطلاعات پایه کاربر را وارد کنید')
                    ->icon('heroicon-o-user')
                    ->headerActions([
                        Action::make('forget_password')
                            ->label('کلمه عبور خود را فراموش کرده اید؟')
                            ->visible(fn(string $operation, ?User $record) => $operation === 'edit' && auth()->id() === $record?->id)

                            ->url(EditProfile::getUrl()),


                        Action::make('reset_password')->label('تنظیم مجدد کلمه عبور')
                            ->requiresConfirmation()
                            ->visible(fn(string $operation, ?User $record) => $operation === 'edit' && auth()->id() !== $record?->id)
                            ->Form([
                                TextInput::make('password')
                                    ->label('رمز عبور')
                                    ->required()
                                    ->password()
                                    ->inlineLabel(true)
                                    ->confirmed()
                                    ->revealable()
                                    ->default(null),
                                TextInput::make('password_confirmation')
                                    ->label('تأیید رمز عبور')
                                    ->required()
                                    ->password()
                                    ->revealable()
                                    ->inlineLabel(true)
                                    ->default(null),
                            ])
                            ->action(function (array $data, User $user) {


                                $user->forceFill([
                                    'password' => $data['password']
                                ])
                                    ->setRememberToken(str()->random(60));
                                $user->save();

                                Notification::make()
                                    ->title('کلمه عبور با موفقیت تنظیم شد')
                                    ->success()
                                    ->send();
                            })
                    ])
                    ->schema([


                        TextInput::make('name')
                            ->label('نام و نام خانوادگی')
                            ->required()
                            ->inlineLabel(true)
                            ->default(null),
                        TextInput::make('email')
                            ->email()
                            ->label("ایمیل")
                            ->required()
                            ->unique(ignoreRecord: true, table: User::class, column: 'email')
                            ->inlineLabel(true)
                            ->default(null),

                        TextInput::make('mobile')
                            ->rules('numeric|digits:11 , start_with:09')
                            ->label("شماره موبایل")
                            ->required()
                            ->unique(ignoreRecord: true, table: User::class, column: 'mobile')
                            ->inlineLabel(true)
                            ->default(null),

                        TextInput::make('password')
                            ->label('رمز عبور')
                            ->required()
                            ->password()
                            ->inlineLabel(true)
                            ->confirmed()
                            ->revealable()
                            ->visibleOn('create')
                            ->default(null),
                        TextInput::make('password_confirmation')
                            ->label('تأیید رمز عبور')
                            ->required()
                            ->password()
                            ->revealable()
                            ->visibleOn('create')
                            ->inlineLabel(true)
                            ->default(null),
                        Select::make('role')
                            ->label('نقش')
                            ->options(['admin' => 'Admin', 'user' => 'User'])
                            ->default('user')
                            ->inlineLabel(true)
                            ->required(),
                        FileUpload::make('avatar_url')
                            ->label('اواتار')
                            ->default(null)
                            ->avatar()
                            ->image()
                            ->imageeditor()
                            ->inlineLabel(true)
                            ->columnSpanFull(),
                        Toggle::make('status')
                            ->inlineLabel(true)
                            ->required(),

                        Placeholder::make('ip')->label('آی پی')->content(request()->ip() ?? 'ثبت نشده'),
                        Placeholder::make('agent')->label('عامل کاربر')->content(request()->userAgent() ?? 'ثبت نشده'),

                    ])->columns(1)
            ])->columns(1);
    }
}
