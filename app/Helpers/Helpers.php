<?php

function generateToken(): string {
    return Str::random(config('constants.token_length'));
}

function generateRandomPassword($length)
    {
        return Str::random($length);
    }