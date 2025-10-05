<?php

namespace App\Support;

use Illuminate\Http\Request;
use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Nonce\NonceGenerator;
use Spatie\Csp\Policies\Policy;
use Spatie\Csp\Value;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy extends Policy implements NonceGenerator
{
    public function configure()
    {
        $this->addInternalDirectives();

        $this->addDirectivesForGravatar();
        //->addDirectivesForCloudflare()
        //->addDirectivesForGoogleFonts()
        //->addDirectivesForBunnyFonts();

        if (\App::isLocal()) {
            // For dev mode
            $this->reportOnly();
        } else {
            $this->addDirective(Directive::UPGRADE_INSECURE_REQUESTS, Value::NO_VALUE);
        }
    }

    /**
     * Generate and return a nonce string.
     */
    public function generate(): string
    {
        return \Vite::useCspNonce(\Str::random());
    }

    public function shouldBeApplied(Request $request, Response $response): bool
    {
        if ($request->segment(index: 1) === 'horizon') {
            return false;
        }

        return true;
    }

    protected function addInternalDirectives(): self
    {
        /* Base / General / Other */
        $this->addDirective(Directive::DEFAULT, Keyword::SELF)
            ->addDirective(Directive::BASE, Keyword::SELF)
            ->addDirective(Directive::CONNECT, Keyword::SELF)
            ->addDirective(Directive::FORM_ACTION, Keyword::SELF)
            ->addDirective(Directive::MEDIA, Keyword::NONE)
            ->addDirective(Directive::OBJECT, Keyword::NONE)
            ->addDirective(Directive::CHILD, Keyword::NONE)
            ->addDirective(Directive::FRAME, Keyword::NONE)
            ->addDirective(Directive::FRAME_ANCESTORS, Keyword::NONE);
        //->addDirective(Directive::REQUIRE_TRUSTED_TYPES_FOR, "'script'"); // Breaks a lot of shit on Chromium

        /* Manifest */
        $this->addDirective(Directive::MANIFEST, [Keyword::SELF, config('app.asset_url')]);

        /* Images */
        $this->addDirective(Directive::IMG, [Keyword::SELF, config('app.asset_url')]);

        /* JS */
        $this->addDirective(Directive::SCRIPT, [Keyword::SELF, Keyword::UNSAFE_EVAL, config('app.asset_url')])
            ->addNonceForDirective(Directive::SCRIPT); // nonce

        /* CSS */
        $this->addDirective(Directive::STYLE, [Keyword::SELF, config('app.asset_url')])
            //->addDirective(Directive::STYLE_ATTR, Keyword::UNSAFE_INLINE)
            ->addNonceForDirective(Directive::STYLE); // nonce

        /* Fonts */
        $this->addDirective(Directive::FONT, [Keyword::SELF, config('app.asset_url')]);

        return $this;
    }

    protected function addDirectivesForCloudflare(): self
    {
        return $this
            ->addDirective(Directive::FONT, 'https://*.cloudflare.com')
            ->addDirective(Directive::SCRIPT, 'https://*.cloudflare.com')
            ->addDirective(Directive::STYLE, 'https://*.cloudflare.com');
    }

    protected function addDirectivesForGravatar(): self
    {
        return $this->addDirective(Directive::IMG, 'https://s.gravatar.com');
    }

    protected function addDirectivesForBootstrap(): self
    {
        return $this
            ->addDirective(Directive::FONT, ['https://*.bootstrapcdn.com'])
            ->addDirective(Directive::SCRIPT, ['https://*.bootstrapcdn.com'])
            ->addDirective(Directive::STYLE, ['https://*.bootstrapcdn.com']);
    }

    protected function addDirectivesForBunnyFonts(): self
    {
        return $this
            ->addDirective(Directive::FONT, 'https://fonts.bunny.net')
            ->addDirective(Directive::STYLE, 'https://fonts.bunny.net');
    }

    protected function addDirectivesForGoogleFonts(): self
    {
        return $this
            ->addDirective(Directive::FONT, 'https://fonts.gstatic.com')
            ->addDirective(Directive::SCRIPT, 'https://fonts.googleapis.com')
            ->addDirective(Directive::STYLE, 'https://fonts.googleapis.com');
    }

    protected function addDirectivesForGoogleAnalytics(): self
    {
        return $this->addDirective(Directive::SCRIPT, 'https://*.google-analytics.com');
    }

    protected function addDirectivesForGoogleTagManager(): self
    {
        return $this->addDirective(Directive::SCRIPT, 'https://*.googletagmanager.com');
    }

    protected function addDirectivesForTwitter(): self
    {
        return $this
            ->addDirective(Directive::SCRIPT, [
                'https://platform.twitter.com',
                'https://*.twimg.com',
            ])
            ->addDirective(Directive::STYLE, [
                'https://platform.twitter.com',
            ])
            ->addDirective(Directive::FRAME, [
                'https://platform.twitter.com',
                'https://syndication.twitter.com',
            ])
            ->addDirective(Directive::FORM_ACTION, [
                'https://platform.twitter.com',
                'https://syndication.twitter.com',
            ]);
    }

    protected function addDirectivesForYouTube(): self
    {
        return $this->addDirective(Directive::FRAME, 'https://*.youtube.com');
    }

    protected function addDirectivesForCarbon(): self
    {
        return $this->addDirective(Directive::SCRIPT, [
            'srv.carbonads.net',
            'script.carbonads.com',
            'cdn.carbonads.com',
        ]);
    }
}
