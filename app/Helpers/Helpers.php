<?php

function generateToken(): string {
    return Str::random(Config::get('constants.token_length'));
}

function generateRandomPassword($length)
    {
        return Str::random($length);
    }