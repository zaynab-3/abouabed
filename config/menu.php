<?php

return ['languages' => ['en' => 'English', 'ar' => 'العربية'] + (env('MENU_FRENCH', false) ? ['fr' => 'Français'] : [])];
