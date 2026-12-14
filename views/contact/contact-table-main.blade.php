<?php

/**
 * Global variables
 * --------------------------------------------------------------
 * @var $app       AppContext      Application context.
 * @var $vm        object          The view model object.
 * @var $uri       SystemUri       System Uri information.
 * @var $chronos   ChronosService  The chronos datetime service.
 * @var $nav       Navigator       Navigator object to build route.
 * @var $asset     AssetService    The Asset manage service.
 * @var $lang      LangService     The language translation service.
 */

declare(strict_types=1);

use Windwalker\Core\Application\AppContext;
use Windwalker\Core\Asset\AssetService;
use Windwalker\Core\DateTime\ChronosService;
use Windwalker\Core\Language\LangService;
use Windwalker\Core\Router\Navigator;
use Windwalker\Core\Router\SystemUri;

/**
 * @var \Lyrasoft\Contact\Entity\Contact $item
 */
?>

<table class="table table-striped">

    {{-- ID --}}
    <tr>
        <th style="width: 30%;">
            @lang('unicorn.field.id')
        </th>
        <td>
            #{{ $item->id
 }}
        </td>
    </tr>

    {{-- Time --}}
    <tr>
        <th>
            @lang('unicorn.field.created')
        </th>
        <td>
            {{ $chronos->toLocalFormat($item->created) }}
        </td>
    </tr>

    {{-- Title --}}
    @if (property_exists($item, 'title'))
        <tr>
            <th >
                @lang('unicorn.field.title')
            </th>
            <td>
                {{ $item->title }}
            </td>
        </tr>
    @endif

    {{-- Name --}}
    @if (property_exists($item, 'name'))
        <tr>
            <th >
                @lang('contact.field.name')
            </th>
            <td>
                {{ $item->name }}
            </td>
        </tr>
    @endif

    {{-- Email --}}
    @if (property_exists($item, 'email'))
        <tr>
            <th >
                @lang('contact.field.email')
            </th>
            <td>
                <a href="mailto://{{ $item->email }}">
                    {{ $item->email ?: '-' }}
                </a>
            </td>
        </tr>
    @endif

    {{-- Phone --}}
    @if (property_exists($item, 'phone'))
        <tr>
            <th >
                @lang('contact.field.phone')
            </th>
            <td>
                <a href="tel://{{ $item->phone }}">
                    {{ $item->phone ?: '-' }}
                </a>
            </td>
        </tr>
    @endif

    {{-- URL --}}
    @if (property_exists($item, 'url'))
        <tr>
            <th >
                @lang('contact.field.url')
            </th>
            <td>
                @php($url = trim($item->url))
                @if (in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true))
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                        {{ $url }}
                    </a>
                @else
                    -
                @endif
            </td>
        </tr>
    @endif

    {{-- Params --}}
    @if (property_exists($item, 'params'))
        {{-- IP --}}
        @if ($item->params['ip'] ?? '')
            <tr>
                <th >
                    IP
                </th>
                <td>
                    {{ $item->params['ip'] ?? '' }}
                </td>
            </tr>
        @endif
    @endif

    {{-- Content --}}
    @if (property_exists($item, 'content'))
        <tr>
            <th >
                @lang('contact.field.content')
            </th>
            <td>
                {!! html_escape($item->content ?: '-', true) !!}
            </td>
        </tr>
    @endif

    @foreach ($item->details as $key => $value)
        <tr>
            <th>
                @if ($lang->has('contact.field.' . $key))
                    @lang('contact.field.' . $key)
                @else
                    {{ $key }}
                @endif
            </th>
            <td>{{ $value }}</td>
        </tr>
    @endforeach
</table>
