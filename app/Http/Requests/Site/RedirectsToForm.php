<?php

namespace App\Http\Requests\Site;

/** After a failed submit, return the visitor to the form on the page rather than the top. */
trait RedirectsToForm
{
    protected function getRedirectUrl(): string
    {
        return strtok(parent::getRedirectUrl(), '#').'#'.$this->formAnchor;
    }
}
