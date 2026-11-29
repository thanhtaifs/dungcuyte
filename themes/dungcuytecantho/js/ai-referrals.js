(function () {
    'use strict';
    // Send only the provider and hostname, never prompts, URL queries or user details.
    var domains = {'chatgpt.com':'chatgpt','chat.openai.com':'chatgpt','perplexity.ai':'perplexity','claude.ai':'claude','gemini.google.com':'gemini','copilot.microsoft.com':'copilot','meta.ai':'meta_ai','grok.com':'grok','chat.mistral.ai':'mistral','chat.deepseek.com':'deepseek','you.com':'you'};
    var host = '';
    try { host = new URL(document.referrer).hostname.toLowerCase(); } catch (e) { return; }
    var source = '';
    Object.keys(domains).some(function (domain) {
        if (host === domain || host.slice(-(domain.length + 1)) === '.' + domain) { source = domains[domain]; return true; }
        return false;
    });
    if (!source || typeof window.gtag !== 'function') { return; }
    try {
        var key = 'hga_ai_referral_' + source;
        if (sessionStorage.getItem(key)) { return; }
        sessionStorage.setItem(key, '1');
    } catch (e) { /* Storage may be disabled. */ }
    window.gtag('event', 'ai_referral', {send_to:'G-CJJEY5LPVG',ai_source:source,ai_referrer_host:host});
}());
