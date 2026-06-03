<?php


namespace App\Support\Traits;

use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

trait AlertasGlobales
{

    public function toastInfo(string $mensaje)
    {
        return LivewireAlert::title($mensaje)
            ->info()
            ->asToast()
            ->timer(5000)
            ->show();
    }


    public function toastSucces(string $mensaje)
    {
        return LivewireAlert::title($mensaje)
            ->success()
            ->asToast()
            ->show();
    }

    public function toastError(string $mensaje)
    {
        return LivewireAlert::title($mensaje)
            ->error()
            ->asToast()
            ->timer(5000)
            ->show();
    }

    public function toastWarning(string $mensaje)
    {
        return LivewireAlert::title($mensaje)
            ->warning()
            ->timer(5000)
            ->asToast()
            ->show();
    }



    public function confirmarAlerta(string $titulo, string $textoConfirmacion)
    {
        return LivewireAlert::title($titulo)
            ->text($textoConfirmacion);
    }


    public function alertSuccess(string $title, string $text)
    {
        return LivewireAlert::title($title)
            ->text($text)
            ->success()
            ->withConfirmButton('Ok')
            ->onConfirm('accionConfirmada')
            ->timer(null)
            ->show();
    }


    public function alertError(string $text)
    {
        return LivewireAlert::title('Error')->text($text)->error()->timer(5000)->show();
    }


    public function alertInfo(string $title,  string $text)
    {
        return LivewireAlert::title($title)->text($text)->info()->timer(5000)->show();
    }


    public function alertWarning(string $title,  string $text)
    {
        return LivewireAlert::title($title)->text($text)->warning()->timer(5000)->show();
    }
}
