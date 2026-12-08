<?php

use App\User;
use App\Status;
use App\History;
use App\MenuAkses;
use App\MasterMenu;
use App\MenuGroupAkses;

    function getMenuParent()
    {
        $akses  = new MenuAkses;
        $menu   = new MenuGroupAkses;

        $count  = $akses->where('userid', Auth::user()->user)->count();

        if($count == 0)
        {
            return view('errors.403');
        }

        $level  = $akses->where('userid', Auth::user()->user)->first()->menu_group_id;

        $data   = $menu
                ->select('menu_master.id AS id', 'menu_master.id_header as id_header', 'menu_master.nama_menu as nama_menu', 'menu_master.type_menu as type_menu', 'menu_master.icon as icon', 'menu_master.route_name as route_name', 'menu_master.class as class', 'menu_master.no_urut as no_urut')
                ->leftJoin('menu_master', 'menu_group_akses.menu_id', '=', 'menu_master.id')
                ->leftJoin('menu_group', 'menu_group_akses.group_id', '=', 'menu_group.id')
                ->leftJoin('menu_akses', 'menu_group.id', '=', 'menu_akses.menu_group_id')
                ->where(['type_menu' => 'header', 'userid' => Auth::user()->user])->orderBy('no_urut')->get();

        if($level == 1)
        {
            $menu = new MasterMenu;

            $data = $menu->where('type_menu', 'header')->orderBy('no_urut')->get();
        }

        return $data;
    }

    function getMenuChild($menu_id)
    {
        $akses  = new MenuAkses;
        $menu   = new MenuGroupAkses;

        $data   = $menu
                ->select('menu_master.id AS id', 'menu_master.id_header as id_header', 'menu_master.nama_menu as nama_menu', 'menu_master.type_menu as type_menu', 'menu_master.icon as icon', 'menu_master.route_name as route_name', 'menu_master.class as class', 'menu_master.no_urut as no_urut')
                ->leftJoin('menu_master', 'menu_group_akses.menu_id', '=', 'menu_master.id')
                ->leftJoin('menu_group', 'menu_group_akses.group_id', '=', 'menu_group.id')
                ->leftJoin('menu_akses', 'menu_group.id', '=', 'menu_akses.menu_group_id')
                ->where([
                    'type_menu' => 'child',
                    'userid' => Auth::user()->user,
                    'id_header' => $menu_id])->orderBy('no_urut')->get();

        $level  = $akses->where('userid', Auth::user()->user)->first()->menu_group_id;

        if($level == 1)
        {
            $menu   = new MasterMenu;

            $data   = $menu->where([
                'type_menu'     => 'child',
                'id_header'     => $menu_id
            ])->orderBy('no_urut')->get();
        }

        return $data;
    }

    function getModul($route_name)
    {
        $modul  = "";
        $menu   = new MasterMenu;
        $count  = $menu->where('route_name', $route_name)->count();

        if($count > 0)
        {
            $modul  = $menu->where('route_name', $route_name)->first()->modul;
        }

        return $modul;
    }

    function recordHistory($id_submission, $activity, $status, $catatan, $userid)
    {
        History::create([
            'id_submission' => $id_submission,
            'activity'      => $activity,
            'catatan'       => $catatan,
            'userid'        => $userid,
            'status_tujuan' => $status
        ]);    
    }

    function getNamaUser($userid)
    {
        $user = User::where('id', $userid)->first();

        return $user->nama;
    }

    function getNamaStatus($status_id, $column)
    {
        $status = Status::where('id', $status_id)->first();
        
        return $status->$column;
    }