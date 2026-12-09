@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <div style="text-align: center; padding: 2rem 0;">
        <h1>CENTRO DE SALUD LOS DESTRIPADORES</h1>
        <p>Proyecto base funcionando con Laravel {{ app()->version() }}.</p>
        <p>Base de datos conectada: <strong>{{ DB::connection()->getDatabaseName() }}</strong></p>
    </div>
   @endsectionsan