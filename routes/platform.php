<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminOmniSearchController;
use App\Http\Controllers\Admin\EmployeeSmsConsentController;
use App\Http\Controllers\Admin\GoogleMailboxOAuthController;
use App\Http\Controllers\Admin\ReferralPrintController;
use App\Http\Controllers\Admin\LsaRecordingController;
use App\Http\Controllers\Admin\RingCentralRecordingController;
use App\Http\Controllers\Admin\WebflowImageUploadController;
use App\Orchid\Screens\Analytics\CallAnalyticsScreen;
use App\Orchid\Screens\Analytics\ScreenSizeAnalyticsScreen;
use App\Orchid\Screens\Contacts\ContactEditScreen;
use App\Orchid\Screens\Contacts\ContactListScreen;
use App\Orchid\Screens\Crm\TaskEditScreen;
use App\Orchid\Screens\Crm\TaskListScreen;
use App\Orchid\Screens\Crm\WorkQueueScreen;
use App\Orchid\Screens\DoorBrands\DoorBrandEditScreen;
use App\Orchid\Screens\DoorBrands\DoorBrandListScreen;
use App\Orchid\Screens\Examples\ExampleActionsScreen;
use App\Orchid\Screens\Examples\ExampleCardsScreen;
use App\Orchid\Screens\Examples\ExampleChartsScreen;
use App\Orchid\Screens\Examples\ExampleFieldsAdvancedScreen;
use App\Orchid\Screens\Examples\ExampleFieldsScreen;
use App\Orchid\Screens\Examples\ExampleGridScreen;
use App\Orchid\Screens\Examples\ExampleLayoutsScreen;
use App\Orchid\Screens\Examples\ExampleScreen;
use App\Orchid\Screens\Examples\ExampleTextEditorsScreen;
use App\Orchid\Screens\Leads\LeadEditScreen;
use App\Orchid\Screens\Lsa\LsaLeadListScreen;
use App\Orchid\Screens\Lsa\LsaLeadViewScreen;
use App\Orchid\Screens\Leads\LeadListScreen;
use App\Orchid\Screens\Mailbox\MailboxComposeScreen;
use App\Orchid\Screens\Mailbox\MailboxListScreen;
use App\Orchid\Screens\Mailbox\MailboxSettingsScreen;
use App\Orchid\Screens\Mailbox\MailboxViewScreen;
use App\Orchid\Screens\Marketing\ContentDatasetsScreen;
use App\Orchid\Screens\PhoneClicks\PhoneClickListScreen;
use App\Orchid\Screens\PhoneClicks\PhoneClickViewScreen;
use App\Orchid\Screens\PlatformScreen;
use App\Orchid\Screens\Promotions\PromotionsScreen;
use App\Orchid\Screens\Referral\PartnerDashboardScreen;
use App\Orchid\Screens\Referral\PartnerLeadListScreen;
use App\Orchid\Screens\Referral\PartnerLinkScreen;
use App\Orchid\Screens\Referral\PartnerRewardListScreen;
use App\Orchid\Screens\Referral\PartnerTrafficScreen;
use App\Orchid\Screens\Referral\ReferralAnalyticsScreen;
use App\Orchid\Screens\Referral\ReferralApplicationListScreen;
use App\Orchid\Screens\Referral\ReferralApplicationViewScreen;
use App\Orchid\Screens\Referral\ReferralPartnerListScreen;
use App\Orchid\Screens\Referral\ReferralRewardListScreen;
use App\Orchid\Screens\RingCentralCalls\RingCentralCallListScreen;
use App\Orchid\Screens\Role\RoleEditScreen;
use App\Orchid\Screens\Role\RoleListScreen;
use App\Orchid\Screens\Seo\SitemapScreen;
use App\Orchid\Screens\System\QueueScreen;
use App\Orchid\Screens\User\UserEditScreen;
use App\Orchid\Screens\User\UserListScreen;
use App\Orchid\Screens\User\UserProfileScreen;
use App\Orchid\Screens\Visits\VisitListScreen;
use App\Orchid\Screens\Visits\VisitViewScreen;
use App\Orchid\Screens\Webflow\WebflowCollectionEditScreen;
use App\Orchid\Screens\Webflow\WebflowCollectionListScreen;
use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the need "dashboard" middleware group. Now create something great!
|
*/

// Main
Route::screen('/main', PlatformScreen::class)
    ->name('platform.main');

Route::get('search', AdminOmniSearchController::class)
    ->name('platform.omni-search');

Route::screen('promotions', PromotionsScreen::class)
    ->name('platform.promotions');

Route::screen('leads', LeadListScreen::class)
    ->name('platform.leads');

Route::screen('lsa', LsaLeadListScreen::class)
    ->name('platform.lsa');

Route::get('employee-sms', [EmployeeSmsConsentController::class, 'show'])->name('platform.employee-sms.show');
Route::post('employee-sms', [EmployeeSmsConsentController::class, 'store'])->name('platform.employee-sms.store');
Route::delete('employee-sms', [EmployeeSmsConsentController::class, 'destroy'])->name('platform.employee-sms.destroy');

Route::screen('lsa/{customer}/{lead}', LsaLeadViewScreen::class)
    ->name('platform.lsa.lead')
    ->whereNumber('customer')
    ->whereNumber('lead');

Route::get('lsa/{customer}/{lead}/recording/{conversation}', [LsaRecordingController::class, 'show'])
    ->name('platform.lsa.recording')
    ->whereNumber('customer')
    ->whereNumber('lead')
    ->whereNumber('conversation');

Route::screen('crm/work', WorkQueueScreen::class)
    ->name('platform.crm.work');

Route::screen('crm/tasks/create', TaskEditScreen::class)
    ->name('platform.crm.tasks.create');

Route::screen('crm/tasks/{task}/edit', TaskEditScreen::class)
    ->name('platform.crm.tasks.edit')
    ->whereNumber('task');

Route::screen('crm/tasks', TaskListScreen::class)
    ->name('platform.crm.tasks');

Route::get('leads/spam', fn () => redirect()->route('platform.leads'))
    ->name('platform.leads.spam');

Route::screen('contacts/create', ContactEditScreen::class)
    ->name('platform.contacts.create');

Route::screen('contacts/{contact}/edit', ContactEditScreen::class)
    ->name('platform.contacts.edit');

Route::screen('contacts', ContactListScreen::class)
    ->name('platform.contacts');

Route::screen('phone-clicks', PhoneClickListScreen::class)
    ->name('platform.phone-clicks');

Route::screen('phone-clicks/{click}', PhoneClickViewScreen::class)
    ->name('platform.phone-clicks.view')
    ->whereNumber('click');

Route::screen('visits', VisitListScreen::class)
    ->name('platform.visits');

Route::screen('visits/{visit}', VisitViewScreen::class)
    ->name('platform.visits.view')
    ->whereNumber('visit');

Route::get('phone-clicks/{click}/recording', [RingCentralRecordingController::class, 'forPhoneClick'])
    ->name('platform.phone-clicks.recording')
    ->whereNumber('click');

Route::screen('ringcentral-calls', RingCentralCallListScreen::class)
    ->name('platform.ringcentral-calls');

Route::screen('analytics/calls', CallAnalyticsScreen::class)
    ->name('platform.analytics.calls');

Route::screen('analytics/screen-sizes', ScreenSizeAnalyticsScreen::class)
    ->name('platform.analytics.screen-sizes');

Route::screen('referral/applications', ReferralApplicationListScreen::class)
    ->name('platform.referral.applications');

Route::screen('referral/applications/{application}', ReferralApplicationViewScreen::class)
    ->name('platform.referral.applications.view')
    ->whereNumber('application');

Route::screen('referral/partners', ReferralPartnerListScreen::class)
    ->name('platform.referral.partners');

Route::screen('referral/rewards', ReferralRewardListScreen::class)
    ->name('platform.referral.rewards');

Route::screen('referral/analytics', ReferralAnalyticsScreen::class)
    ->name('platform.referral.analytics');

Route::screen('referral/my-dashboard', PartnerDashboardScreen::class)
    ->name('platform.referral.my-dashboard');

Route::screen('referral/my-leads', PartnerLeadListScreen::class)
    ->name('platform.referral.my-leads');

Route::screen('referral/my-traffic', PartnerTrafficScreen::class)
    ->name('platform.referral.my-traffic');

Route::screen('referral/my-rewards', PartnerRewardListScreen::class)
    ->name('platform.referral.my-rewards');

Route::screen('referral/my-link', PartnerLinkScreen::class)
    ->name('platform.referral.my-link');

Route::get('referral/print/{format}', [ReferralPrintController::class, 'show'])
    ->name('platform.referral.print')
    ->where('format', 'poster|flyer|cards');

Route::get('ringcentral-calls/{call}/recording', [RingCentralRecordingController::class, 'forCall'])
    ->name('platform.ringcentral-calls.recording')
    ->whereNumber('call');

Route::screen('leads/{lead}/edit', LeadEditScreen::class)
    ->name('platform.leads.edit');

Route::screen('mailbox', MailboxListScreen::class)
    ->name('platform.mailbox');

Route::screen('mailbox/settings', MailboxSettingsScreen::class)
    ->name('platform.mailbox.settings');

Route::get('mailbox/google/redirect', [GoogleMailboxOAuthController::class, 'redirect'])
    ->name('platform.mailbox.google.redirect');

Route::get('mailbox/google/callback', [GoogleMailboxOAuthController::class, 'callback'])
    ->name('platform.mailbox.google.callback');

Route::screen('mailbox/compose', MailboxComposeScreen::class)
    ->name('platform.mailbox.compose');

Route::screen('mailbox/{message}', MailboxViewScreen::class)
    ->name('platform.mailbox.view');

Route::screen('content-datasets', ContentDatasetsScreen::class)
    ->name('platform.content-datasets');

Route::screen('sitemap', SitemapScreen::class)
    ->name('platform.sitemap');

Route::screen('door-brands', DoorBrandListScreen::class)
    ->name('platform.door-brands');

Route::screen('door-brands/{slug}/edit', DoorBrandEditScreen::class)
    ->name('platform.door-brands.edit');

Route::screen('queue', QueueScreen::class)
    ->name('platform.queue');

// Platform > Profile
Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Profile'), route('platform.profile')));

// Platform > System > Users > User
Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit')
    ->breadcrumbs(fn (Trail $trail, $user) => $trail
        ->parent('platform.systems.users')
        ->push($user->name, route('platform.systems.users.edit', $user)));

// Platform > System > Users > Create
Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.users')
        ->push(__('Create'), route('platform.systems.users.create')));

// Platform > System > Users
Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Users'), route('platform.systems.users')));

// Platform > System > Roles > Role
Route::screen('roles/{role}/edit', RoleEditScreen::class)
    ->name('platform.systems.roles.edit')
    ->breadcrumbs(fn (Trail $trail, $role) => $trail
        ->parent('platform.systems.roles')
        ->push($role->name, route('platform.systems.roles.edit', $role)));

// Platform > System > Roles > Create
Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.systems.roles.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.roles')
        ->push(__('Create'), route('platform.systems.roles.create')));

// Platform > System > Roles
Route::screen('roles', RoleListScreen::class)
    ->name('platform.systems.roles')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Roles'), route('platform.systems.roles')));

// Example...
Route::screen('example', ExampleScreen::class)
    ->name('platform.example')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push('Example Screen'));

Route::screen('/examples/form/fields', ExampleFieldsScreen::class)->name('platform.example.fields');
Route::screen('/examples/form/advanced', ExampleFieldsAdvancedScreen::class)->name('platform.example.advanced');
Route::screen('/examples/form/editors', ExampleTextEditorsScreen::class)->name('platform.example.editors');
Route::screen('/examples/form/actions', ExampleActionsScreen::class)->name('platform.example.actions');

Route::screen('/examples/layouts', ExampleLayoutsScreen::class)->name('platform.example.layouts');
Route::screen('/examples/grid', ExampleGridScreen::class)->name('platform.example.grid');
Route::screen('/examples/charts', ExampleChartsScreen::class)->name('platform.example.charts');
Route::screen('/examples/cards', ExampleCardsScreen::class)->name('platform.example.cards');

// Route::screen('idea', Idea::class, 'platform.screens.idea');

Route::screen('webflow/{collection}', WebflowCollectionListScreen::class)
    ->name('platform.webflow.collection');

Route::screen('webflow/{collection}/{item}/edit', WebflowCollectionEditScreen::class)
    ->name('platform.webflow.collection.edit');

Route::post('webflow/upload-image', [WebflowImageUploadController::class, 'upload'])
    ->name('platform.webflow.upload-image');
Route::post('webflow/delete-image', [WebflowImageUploadController::class, 'delete'])
    ->name('platform.webflow.delete-image');
