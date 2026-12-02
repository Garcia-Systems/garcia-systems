{{--
    Describes what the site actually does. Update it (and the effective date) when that changes:
    the contact form's fields, the session driver, mail, hosting, or anything loaded from another site.
--}}
<x-layouts.app title="Privacy policy" page-description="What garciasystems.org collects, why, who helps process it, the cookies it sets, how long data is kept, and how to ask for a message to be deleted.">
    <section class="mx-auto max-w-3xl px-6 py-16">
        <h1 class="text-4xl font-bold text-white md:text-6xl">Privacy policy</h1>
        <p class="mt-6 text-sm text-slate-400">Effective December 2, 2026</p>

        <div class="gs-about-body">
            <p>garciasystems.org is run by Garcia Systems LLC, Williamsburg, Virginia, USA. I'm David Garcia, and I'm the only person behind it. This policy explains what the site collects, why, and your choices. Questions: write to me through the <a href="{{ route('contact') }}">contact page</a>.</p>

            <h2>What the site collects</h2>
            <ul>
                <li><strong>Contact messages:</strong> if you use the contact form, the site stores your name, your email address, the subject if you give one, your message, and the date and time you sent it. It also keeps a contact record with your name and email address so that later messages from the same address stay together, and I may add my own notes to that record.</li>
                <li><strong>Spam checks:</strong> when you send the form, your IP address and a verification code from your browser are sent to Cloudflare to confirm you are a person. The site does not store your IP address with your message.</li>
                @if(config('garcia.features.ai_assessment'))
                    <li><strong>Assessment answers:</strong> if you take the AI Readiness Assessment, the site stores your answers and your result, and your name, email address and company if you choose to give them.</li>
                @endif
                <li><strong>Technical data:</strong> like most websites, the hosting and network providers record IP addresses and request details in their logs. When the site sends an email about your message, your email address is written to the site's own log.</li>
            </ul>
            <p>There are no visitor accounts: the only login is my own. The site does not use advertising trackers, and I do not sell or rent your information.</p>
            <p>The site uses Cloudflare Web Analytics to count visits. It sets no cookies and collects no personal data.</p>

            <h2>How it is used</h2>
            <p>To read and answer your message, to keep spam out, and to keep the site secure. When you send a message, the site emails it to me and emails a confirmation to the address you gave, with a copy of your subject and message.</p>

            <h2>Cookies</h2>
            <p>The site sets only the cookies it needs to work: session cookies that carry a form from one page to the next and keep me signed in to the admin, and one that protects forms against forgery. They expire after two hours. The network provider, Cloudflare, sets a security cookie to tell visitors from automated traffic. There are no advertising or tracking cookies, so there is nothing to opt out of.</p>

            <h2>Services that process data for the site</h2>
            <ul>
                <li><strong>Laravel Cloud</strong> hosts the site and its database in its US East (Virginia) region, so the data is stored in the United States.</li>
                <li><strong>Cloudflare</strong> delivers the pages, protects the site from attacks, and runs the Turnstile check on the contact form.</li>
                <li><strong>Google Workspace</strong> (Gmail) sends the two emails described above.</li>
                <li><strong>YouTube (Google)</strong> plays the embedded videos. The site uses YouTube's privacy-enhanced mode, so YouTube sets cookies only when you press play. Loading a page with videos still connects your browser to YouTube.</li>
                <li><strong>Substack</strong> hosts some of my articles. Their preview images load from Substack's servers, and following a link to one of those articles takes you to Substack, under Substack's privacy policy.</li>
            </ul>
            <p>Each receives only what it needs to do its job. Links to YouTube, Substack, LinkedIn and GitHub lead to those sites, which have their own policies.</p>

            <h2>How long it is kept</h2>
            <p>Contact messages and the contact record that goes with them are kept until they are no longer needed or until you ask me to delete them. Nothing is deleted automatically. Copies of the notification emails stay in my inbox until I delete them.</p>

            <h2>Your choices</h2>
            <p>To have a message deleted, or to ask for a copy or a correction of what the site holds about you, write to me through the <a href="{{ route('contact') }}">contact page</a> from the same email address. I will delete the message, the contact record and my copy of the email.</p>

            <h2>Children</h2>
            <p>The site is written for adults. I do not knowingly collect personal information from children under 13. If you believe a child has sent me information, tell me and I will delete it.</p>

            <h2>Changes</h2>
            <p>I will post any change here with a new effective date.</p>
        </div>
    </section>
</x-layouts.app>
