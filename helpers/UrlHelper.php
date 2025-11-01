<?php

function form_action($path)
{
    return BASE_URL . '/' . ltrim($path, '/');
}
