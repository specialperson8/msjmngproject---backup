<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Prophecy\Call\Call;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   *
   * @return void
   */
  public function run()
  {
    //insert tabel sys_roles
    DB::table('sys_roles')->insert([
      'idroles' => 'admins',
      'name' => 'Admin',
      'description' => 'Administrator'
    ]);
    DB::table('sys_roles')->insert([
      'idroles' => 'usersx',
      'name' => 'Users',
      'description' => 'Regular Users'
    ]);

    //insert tabel users
    DB::table('users')->insert([
      'username' => 'msjit',
      'firstname' => 'Admin',
      'lastname' => 'MIS',
      'email' => 'msjit@spunindo.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'admins'
    ]);

    // Insert 10 normal users TODO: jangan lupa comment kalo sudah selesai testing
    DB::table('users')->insert([
      'username' => 'user1',
      'firstname' => 'John',
      'lastname' => 'Doe',
      'email' => 'john.doe@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user2',
      'firstname' => 'Jane',
      'lastname' => 'Smith',
      'email' => 'jane.smith@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user3',
      'firstname' => 'Michael',
      'lastname' => 'Johnson',
      'email' => 'michael.johnson@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user4',
      'firstname' => 'Emily',
      'lastname' => 'Williams',
      'email' => 'emily.williams@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user5',
      'firstname' => 'David',
      'lastname' => 'Brown',
      'email' => 'david.brown@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user6',
      'firstname' => 'Sarah',
      'lastname' => 'Jones',
      'email' => 'sarah.jones@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user7',
      'firstname' => 'Robert',
      'lastname' => 'Garcia',
      'email' => 'robert.garcia@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user8',
      'firstname' => 'Lisa',
      'lastname' => 'Martinez',
      'email' => 'lisa.martinez@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user9',
      'firstname' => 'James',
      'lastname' => 'Anderson',
      'email' => 'james.anderson@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);
    DB::table('users')->insert([
      'username' => 'user10',
      'firstname' => 'Maria',
      'lastname' => 'Taylor',
      'email' => 'maria.taylor@example.com',
      'password' => bcrypt('magang2025'),
      'idroles' => 'usersx'
    ]);

    //insert tabel sys_gmenu
    DB::table('sys_gmenu')->insert([
      'gmenu' => 'blankx',
      'urut' => 1,
      'name' => '-',
      'icon' => '-'
    ]);
    DB::table('sys_gmenu')->insert([
      'gmenu' => 'master',
      'urut' => 2,
      'name' => 'Master',
      'icon' => 'ni-collection'
    ]);
    DB::table('sys_gmenu')->insert([
      'gmenu' => 'transc',
      'urut' => 3,
      'name' => 'Transactions',
      'icon' => 'ni-collection'
    ]);
    DB::table('sys_gmenu')->insert([
      'gmenu' => 'report',
      'urut' => 4,
      'name' => 'Report',
      'icon' => 'ni-single-copy-04'
    ]);
    DB::table('sys_gmenu')->insert([
      'gmenu' => 'system',
      'urut' => 5,
      'name' => 'System',
      'icon' => 'ni-mobile-button'
    ]);

    //insert tabel sys_dmenu
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'blankx',
      'dmenu' => 'dashbr',
      'urut' => 1,
      'name' => 'Dashboard',
      'url' => 'dashboard',
      'icon' => 'ni-tv-2',
      'tabel' => '-',
      'layout' => 'manual'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'gmenux',
      'urut' => 1,
      'name' => 'Group Menu',
      'url' => 'sysgmenu',
      'icon' => 'ni-collection',
      'tabel' => 'sys_gmenu',
      'layout' => 'standr'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'dmenux',
      'urut' => 2,
      'name' => 'List Menu',
      'url' => 'sysdmenu',
      'icon' => 'ni-collection',
      'tabel' => 'sys_dmenu',
      'layout' => 'master'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'rolesx',
      'urut' => 3,
      'name' => 'Roles',
      'url' => 'sysroles',
      'icon' => 'ni-collection',
      'tabel' => 'sys_roles',
      'layout' => 'standr'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'authxx',
      'urut' => 4,
      'name' => 'Authorize',
      'url' => 'sysauth',
      'icon' => 'ni-single-copy-04',
      'tabel' => 'sys_auth',
      'layout' => 'system'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'tablex',
      'urut' => 5,
      'name' => 'Tabel Menu',
      'url' => 'systbl',
      'icon' => 'ni-single-copy-04',
      'tabel' => 'sys_table',
      'layout' => 'system'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'usersx',
      'urut' => 6,
      'name' => 'Users',
      'url' => 'sysuser',
      'icon' => 'ni-single-02',
      'tabel' => 'users',
      'layout' => 'master'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'sysidx',
      'urut' => 7,
      'name' => 'Generate ID',
      'url' => 'sysid',
      'icon' => 'ni-ui-04',
      'tabel' => 'sys_id',
      'layout' => 'master',
      'js' => '1'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'syscnt',
      'urut' => 8,
      'name' => 'ID Counter',
      'url' => 'syscnt',
      'icon' => 'ni-ui-04',
      'tabel' => 'sys_counter',
      'layout' => 'standr'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'system',
      'dmenu' => 'setupx',
      'urut' => 9,
      'name' => 'Setup',
      'url' => 'sysapp',
      'icon' => 'ni-ui-04',
      'tabel' => 'sys_app',
      'layout' => 'master'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'master',
      'dmenu' => 'msenum',
      'urut' => 1,
      'name' => 'Default Value',
      'url' => 'msenum',
      'icon' => 'ni-ui-04',
      'tabel' => 'sys_enum',
      'layout' => 'master'
    ]);
    DB::table('sys_dmenu')->insert([
      'gmenu' => 'report',
      'dmenu' => 'rsyslg',
      'urut' => 1,
      'name' => 'Log User',
      'url' => 'rsyslg',
      'icon' => 'ni-ui-04',
      'tabel' => '-',
      'layout' => 'report'
    ]);
    DB::table('sys_dmenu')->insert(
      [
        'dmenu' => "archiv",
        'gmenu' => "blankx",
        'urut' => "3",
        'name' => "Arsip",
        'icon' => "far fa-clock",
        'url' => "archives",
        'tabel' => "boards",
        'where' => "",
        'layout' => "manual",
        'sub' => "",
        'show' => "1",
        'js' => "0",
        'notif' => "",
        'isactive' => "1",
        'created_at' => "2025-09-01 09:25:32",
        'updated_at' => "2025-09-01 09:25:32",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );
    DB::table('sys_dmenu')->insert(
      [
        'dmenu' => "boards",
        'gmenu' => "blankx",
        'urut' => "2",
        'name' => "Boards",
        'icon' => "fas fa-columns",
        'url' => "boards",
        'tabel' => "boards",
        'where' => "",
        'layout' => "manual",
        'sub' => "",
        'show' => "1",
        'js' => "0",
        'notif' => "",
        'isactive' => "1",
        'created_at' => "2025-09-01 09:18:46",
        'updated_at' => "2025-09-03 10:29:14",
        'user_create' => "msjit",
        'user_update' => "msjit",
      ]
    );
    DB::table('sys_dmenu')->insert(
      [
        'dmenu' => "notifx",
        'gmenu' => "blankx",
        'urut' => "4",
        'name' => "Notifikasi",
        'icon' => "far fa-bell",
        'url' => "notifications",
        'tabel' => "-",
        'where' => "",
        'layout' => "manual",
        'sub' => "",
        'show' => "1",
        'js' => "0",
        'notif' => "",
        'isactive' => "1",
        'created_at' => "2025-09-01 09:28:41",
        'updated_at' => "2025-09-01 09:28:41",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );


    //insert tabel sys_auth        
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'blankx',
      'dmenu' => 'dashbr',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'usersx',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'rolesx',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'authxx',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'tablex',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'setupx',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'gmenux',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'dmenux',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'sysidx',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'system',
      'dmenu' => 'syscnt',
      'add' => '0',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'master',
      'dmenu' => 'msenum',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert([
      'idroles' => 'admins',
      'gmenu' => 'report',
      'dmenu' => 'rsyslg',
      'add' => '1',
      'edit' => '0',
      'delete' => '0'
    ]);
    DB::table('sys_auth')->insert(
      [
        'idroles' => "admins",
        'dmenu' => "archiv",
        'gmenu' => "blankx",
        'add' => "1",
        'edit' => "1",
        'delete' => "1",
        'approval' => "1",
        'value' => "1",
        'print' => "1",
        'excel' => "1",
        'pdf' => "1",
        'rules' => "1",
        'isactive' => "1",
        'created_at' => "2025-09-01 09:32:01",
        'updated_at' => "2025-09-01 09:32:01",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );
    //insert tabel sys_auth        
    DB::table('sys_auth')->insert([
      'idroles' => 'usersx',
      'gmenu' => 'blankx',
      'dmenu' => 'dashbr',
      'add' => '1',
      'edit' => '1',
      'delete' => '1'
    ]);
    DB::table('sys_auth')->insert(
      [
        'idroles' => "usersx",
        'dmenu' => "archiv",
        'gmenu' => "blankx",
        'add' => "1",
        'edit' => "1",
        'delete' => "1",
        'approval' => "0",
        'value' => "0",
        'print' => "0",
        'excel' => "0",
        'pdf' => "0",
        'rules' => "0",
        'isactive' => "1",
        'created_at' => "2025-09-01 11:52:59",
        'updated_at' => "2025-09-01 11:52:59",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );
    DB::table('sys_auth')->insert(
      [
        'idroles' => "admins",
        'dmenu' => "boards",
        'gmenu' => "blankx",
        'add' => "1",
        'edit' => "1",
        'delete' => "1",
        'approval' => "1",
        'value' => "1",
        'print' => "1",
        'excel' => "1",
        'pdf' => "1",
        'rules' => "1",
        'isactive' => "1",
        'created_at' => "2025-09-01 09:31:31",
        'updated_at' => "2025-09-01 09:31:31",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );
    DB::table('sys_auth')->insert(
      [
        'idroles' => "usersx",
        'dmenu' => "boards",
        'gmenu' => "blankx",
        'add' => "1",
        'edit' => "1",
        'delete' => "1",
        'approval' => "0",
        'value' => "0",
        'print' => "0",
        'excel' => "0",
        'pdf' => "0",
        'rules' => "0",
        'isactive' => "1",
        'created_at' => "2025-09-01 11:52:27",
        'updated_at' => "2025-09-01 11:52:27",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );
    DB::table('sys_auth')->insert(
      [
        'idroles' => "admins",
        'dmenu' => "notifx",
        'gmenu' => "blankx",
        'add' => "1",
        'edit' => "1",
        'delete' => "1",
        'approval' => "1",
        'value' => "1",
        'print' => "1",
        'excel' => "1",
        'pdf' => "1",
        'rules' => "1",
        'isactive' => "1",
        'created_at' => "2025-09-01 09:32:33",
        'updated_at' => "2025-09-01 09:32:33",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );
    DB::table('sys_auth')->insert(
      [
        'idroles' => "usersx",
        'dmenu' => "notifx",
        'gmenu' => "blankx",
        'add' => "1",
        'edit' => "1",
        'delete' => "1",
        'approval' => "1",
        'value' => "1",
        'print' => "1",
        'excel' => "1",
        'pdf' => "1",
        'rules' => "1",
        'isactive' => "1",
        'created_at' => "2025-09-01 11:53:13",
        'updated_at' => "2025-09-01 11:53:13",
        'user_create' => "msjit",
        'user_update' => "",
      ]
    );

    // MIS Intern menu - dipindahkan ke seeder terpisah
    $this->call(tabel_mis_intern_menu::class);

    //sys_enum
    DB::table('sys_enum')->insert([
      'idenum' => 'isactive',
      'value' => '1',
      'name' => 'Active'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'isactive',
      'value' => '0',
      'name' => 'Not Active'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'status',
      'value' => '1',
      'name' => 'Sukses'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'status',
      'value' => '0',
      'name' => 'Gagal'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'questions',
      'value' => '1',
      'name' => 'YA'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'questions',
      'value' => '0',
      'name' => 'TIDAK'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'manual',
      'name' => 'Manual'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'master',
      'name' => 'Master'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'system',
      'name' => 'System'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'report',
      'name' => 'Report'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'transc',
      'name' => 'Transaction'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'standr',
      'name' => 'Standard'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'layout',
      'value' => 'sublnk',
      'name' => 'Sub Link'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'int',
      'name' => 'Internal'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'ext',
      'name' => 'External'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'th4',
      'name' => 'Tahun 4 digit'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'th2',
      'name' => 'Tahun 2 Digit'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'bln',
      'name' => 'Bulan'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'tgl',
      'name' => 'Tanggal'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'source',
      'value' => 'cnt',
      'name' => 'Counter'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'position',
      'value' => '0',
      'name' => 'Standard'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'position',
      'value' => '1',
      'name' => 'Header'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'position',
      'value' => '2',
      'name' => 'Detail'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'position',
      'value' => '3',
      'name' => 'Left'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'position',
      'value' => '4',
      'name' => 'Right'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'char',
      'name' => 'Char'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'string',
      'name' => 'String'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'email',
      'name' => 'Email'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'enum',
      'name' => 'Select Option'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'image',
      'name' => 'Image'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'join',
      'name' => 'Join'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'number',
      'name' => 'Number'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'password',
      'name' => 'Password'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'report',
      'name' => 'Report'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'text',
      'name' => 'Text'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'hidden',
      'name' => 'Hidden'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'date',
      'name' => 'Date'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'date2',
      'name' => 'Date Between'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'file',
      'name' => 'File Upload'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'search',
      'name' => 'Modal Search'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'currency',
      'name' => 'Currency'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'type',
      'value' => 'sublink',
      'name' => 'Sub Link'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'primary',
      'value' => '1',
      'name' => 'YA'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'primary',
      'value' => '0',
      'name' => 'TIDAK'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'primary',
      'value' => '2',
      'name' => 'UNIQUE'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'tahun',
      'value' => '2024',
      'name' => '2024'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'tahun',
      'value' => '2025',
      'name' => '2025'
    ]);
    DB::table('sys_enum')->insert([
      'idenum' => 'tahun',
      'value' => '2026',
      'name' => '2026'
    ]);

    //insert tabel sys_app        
    DB::table('sys_app')->insert([
      'appid' => 'msjmngproject',
      'appname' => 'MSJMNGProject',
      'description' => 'MSJ Management Project',
      'company' => 'PT MULTI SPUNINDO JAYA Tbk',
      'address' => 'Desa Jabaran, Balongbendo 61263.',
      'city' => 'SIDOARJO',
      'province' => 'JAWA TIMUR',
      'country' => 'INDONESIA',
      'telephone' => '+62-31-897 1301, 897 5555',
      'fax' => '+62-31-897 6666'
    ]);

    //other seeder
    $this->call([
      tabel_users::class,
      tabel_tabel_menu::class,
      tabel_sys_gmenu::class,
      tabel_sys_dmenu::class,
      tabel_sys_enum::class,
      tabel_sys_id::class,
      tabel_sys_counter::class,
      tabel_sys_app::class,
      tabel_sys_role::class,
      tabel_sys_auth::class,
      tabel_rpt_syslog::class,
      menu_rpt_seeder::class,
      tabel_rpt_seeder::class,
      example_call_seed::class,
      tabel_boards::class,
    ]);
  }
}
