<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase
        title="Crear cuenta"
        description=""
    >
        <Head title="Registro - Frappería" />

        <div class="mb-4 flex items-center justify-center">
            <span class="rounded-full bg-gradient-to-r from-pink-500/15 via-rose-500/15 to-orange-400/15 px-3.5 py-1 text-xs font-semibold tracking-wide text-pink-600 dark:text-pink-300">
                Frappes & Chamoyadas · Alta de Usuario
            </span>
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-5">
            <div class="grid gap-4">
                <div class="grid gap-2">
                    <Label for="name" class="font-medium">Nombre completo</Label>
                    <Input
                        id="name"
                        type="text"
                        required
                        autofocus
                        tabindex="1"
                        autocomplete="name"
                        v-model="form.name"
                        placeholder="Armando López"
                        class="focus-visible:ring-pink-500"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email" class="font-medium">Correo electrónico</Label>
                    <Input
                        id="email"
                        type="email"
                        required
                        tabindex="2"
                        autocomplete="email"
                        v-model="form.email"
                        placeholder="cajero1@gmail.com"
                        class="focus-visible:ring-pink-500"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="password" class="font-medium">Contraseña</Label>
                    <Input
                        id="password"
                        type="password"
                        required
                        tabindex="3"
                        autocomplete="new-password"
                        v-model="form.password"
                        placeholder="Mínimo 8 caracteres"
                        class="focus-visible:ring-pink-500"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation" class="font-medium">Confirmar contraseña</Label>
                    <Input
                        id="password_confirmation"
                        type="password"
                        required
                        tabindex="4"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        placeholder="Repite tu contraseña"
                        class="focus-visible:ring-pink-500"
                    />
                    <InputError :message="form.errors.password_confirmation" />
                </div>

                <Button
                    type="submit"
                    class="mt-2 w-full bg-gradient-to-r from-pink-600 to-orange-500 font-semibold text-white shadow-sm transition hover:from-pink-700 hover:to-orange-600"
                    tabindex="5"
                    :disabled="form.processing"
                >
                    <LoaderCircle v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                    {{ form.processing ? 'Creando cuenta...' : 'Crear cuenta' }}
                </Button>
            </div>

            <div class="border-t pt-4 text-center text-sm text-muted-foreground">
                ¿Ya tienes una cuenta?
                <TextLink :href="route('login')" class="font-semibold text-pink-600 hover:text-pink-700 dark:text-pink-400 underline underline-offset-4" :tabindex="6">
                    Iniciar sesión
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>