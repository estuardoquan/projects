# Laravel

## Fresh install

Since there is a new version of Laravel (12) we'll be installing a new application via composer on docker.
There is no need to name the application since docker workdir is on /var/www/html.

```
docker compose run --rm php composer create-project laravel/laravel ./
```

## Fresh Passport install

There is a new version of Laravel Passport as well so we'll be creating a fresh instalation and modifying some of the migrations

```
docker compose run --rm php artisan install:api --passport
```

For further information on how to configure Laravel Passport please see: [Deploying Passport](https://laravel.com/docs/12.x/passport#deploying-passport)

### Passport Migrations

#### UUID Users

Add the `Illuminate\Database\Eloquent\Concerns\HasUuids` trait to the User model and change the user migration to reflect that change.

```
#remove
$table->id();

#add
$table->uuid('id')->primary();
```

We'll also be changing all of the necessary passport migrations:

```
#remove
$table->ForeignId('user_id')->index();

#add
$table->ForeignUuid('user_id')->index();
```

### NPM

First check for updates on project npm packages and install.

```
compose run --rm php-vite ncu
compose run --rm php-vite ncu -u
compose run --rm php-vite npm install
```

#### Typescript tsconfig.json

For a clean typescript install run:

```
compose run --rm php-vite npm install -D typescript @types/node
```

Copy typescript config file for laravel into `tsconfig.json`:

```
{
    "extends": "@vue/tsconfig/tsconfig.json",
    "compilerOptions": {
        "target": "ESNext",
        "module": "NodeNext",
        "strict": true,
        "jsx": "preserve",
        "moduleResolution": "nodenext",
        "esModuleInterop": true,
        "lib": ["ESNext", "DOM"],
        "types": ["vite/client", "vue"],
        "baseUrl": ".",
        "paths": {
            "@/*": ["resources/*"]
        }
    },
    "include": [
        "vite.config.ts",
        "*.d.ts",
        "resources/**/*.ts",
        "resources/**/*.vue"
    ],
    "exclude": ["node_modules"]
}
```

#### vite.config.ts

For a clean vue install run:

```
compose run --rm php-vite npm install -D npm install -D vue @vitejs/plugin-vue vue-tsc @vue/tsconfig
```

Copy vite config file for laravel into `vite.config.ts`

```
import { defineConfig, type UserConfig } from "vite";
import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import smallstep from "vite-plugin-smallstep";
import path from "path";

export default defineConfig(async ({ mode }): Promise<UserConfig> => {
    return {
        server: {
            host: true,
            port: 5173,
            hmr: {
                host: process.env.VITECONFIG_HMR_HOST,
                clientPort: process.env.VITECONFIG_HMR_CLIENT_PORT,
            },
        },
        resolve: {
            alias: {
                "@": path.resolve(__dirname, "./resources"),
                // vue: "vue/dist/vue.esm-bundler.js",
            },
        },
        plugins: [
            laravel({
                input: [
                    path.resolve(__dirname, "./resources/ts/app.ts"),
                ],
                refresh: true,
            }),
            smallstep({
                steppath: process.env.VITECONFIG_STEPPATH,
            }),
            tailwindcss(),
            vue(),
        ],
    };
});
```

This vite config file uses `"vite-plugin-smallstep": "github:estuardoquan/vite-plugin-smallstep"` as a dev dependencie;

to install run:

```
compose run --rm php-vite npm install -D github:estuardoquan/vite-plugin-smallstep
```

Finally copy onto env.d.ts :

```
namespace NodeJS {
    interface ProcessEnv {
        readonly VITECONFIG_HMR_HOST: string;
        readonly VITECONFIG_HMR_CLIENTPORT: number;
        readonly VITECONFIG_STEPPATH: string;
    }
}
```

#### shadcn-vue

To run a clean install of shadcn-vue run:

```
compose run --rm npm -D install shadcn-vue class-variance-authority clsx tailwind-merge lucide-vue-next tw-animate-css
```

Next run:

```
npx shadcn-vue init
```

### Inertia

#### Server-side

For a clean inertia.js install run:

```
compose run --rm php composer require inertiajs/inertia-laravel
```
