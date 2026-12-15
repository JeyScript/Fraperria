<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthBase
        title="Frappería"
        description="Inicia sesión con tu cuenta de caja o administración"
    >
        <Head title="Iniciar sesión - Frappería" />

        <div class="mb-4 flex items-center justify-center">
            <span class="rounded-full bg-gradient-to-r from-pink-500/15 via-rose-500/15 to-orange-400/15 px-3.5 py-1 text-xs font-semibold tracking-wide text-pink-600 dark:text-pink-300">
                Frappes & Chamoyadas · Acceso al Sistema
            </span>
        </div>

        <div v-if="status" class="mb-4 rounded-lg bg-emerald-50 p-2.5 text-center text-sm font-medium text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-5">
            <div class="grid gap-4">
                <div class="grid gap-2">
                    <Label for="email" class="font-medium">Correo electrónico</Label>
                    <Input
                        id="email"
                        type="email"
                        required
                        autofocus
                        tabindex="1"
                        autocomplete="email"
                        v-model="form.email"
                        placeholder="cajero1@gmail.com"
                        class="focus-visible:ring-pink-500"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password" class="font-medium">Contraseña</Label>
                        <TextLink
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs font-medium text-pink-600 hover:text-pink-700 dark:text-pink-400"
                            :tabindex="5"
                        >
                            ¿Olvidaste tu contraseña?
                        </TextLink>
                    </div>
                    <Input
                        id="password"
                        type="password"
                        required
                        tabindex="2"
                        autocomplete="current-password"
                        v-model="form.password"
                        placeholder="••••••••"
                        class="focus-visible:ring-pink-500"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <div class="flex items-center justify-between pt-1" tabindex="3">
                    <Label for="remember" class="flex cursor-pointer items-center space-x-2.5 text-sm text-muted-foreground">
                        <Checkbox id="remember" v-model:checked="form.remember" tabindex="4" class="data-[state=checked]:border-pink-600 data-[state=checked]:bg-pink-600" />
                        <span>Mantener sesión abierta</span>
                    </Label>
                </div>

                <Button
                    type="submit"
                    class="mt-2 w-full bg-gradient-to-r from-pink-600 to-orange-500 font-semibold text-white shadow-sm transition hover:from-pink-700 hover:to-orange-600"
                    tabindex="4"
                    :disabled="form.processing"
                >
                    <LoaderCircle v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                    {{ form.processing ? 'Entrando...' : 'Entrar al POS' }}
                </Button>
            </div>

            <div class="border-t pt-4 text-center text-sm text-muted-foreground">
                ¿Aún no tienes cuenta?
                <TextLink :href="route('register')" class="font-semibold text-pink-600 hover:text-pink-700 dark:text-pink-400" :tabindex="5">
                    Registrar usuario
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>