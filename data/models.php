<?php
// AI model directory data. Edit this file to update the directory, calculator and picker.
// Prices are USD per 1M tokens, copied from each provider's official page on the date below.
// 'tier': flagship | balanced | fast | budget. Leave a price as null if unknown (shows "See provider").
return [
  'asOf' => '2026-10-31',
  'sources' => [
    'Anthropic' => 'https://platform.claude.com/docs/en/about-claude/pricing',
    'OpenAI'    => 'https://developers.openai.com/api/docs/models',
    'Google'    => 'https://ai.google.dev/gemini-api/docs/pricing',
  ],
  'models' => [
    ['provider'=>'Anthropic','name'=>'Claude Fable 5.1','id'=>'claude-fable-5-1','tier'=>'flagship','best'=>'Demanding reasoning and long-horizon agentic work','context'=>'1M tokens','in'=>10,'out'=>50,'note'=>'Slower than the other Claude models.'],
    ['provider'=>'Anthropic','name'=>'Claude Opus 5.5','id'=>'claude-opus-5-5','tier'=>'flagship','best'=>'Long-running agentic coding and knowledge work','context'=>'1M tokens','in'=>4,'out'=>20,'note'=>'Anthropic suggests starting here for most workloads.'],
    ['provider'=>'Anthropic','name'=>'Claude Sonnet 5.5','id'=>'claude-sonnet-5-5','tier'=>'balanced','best'=>'Best combination of speed and intelligence','context'=>'1M tokens','in'=>2,'out'=>10,'note'=>''],
    ['provider'=>'Anthropic','name'=>'Claude Haiku 5.5','id'=>'claude-haiku-5-5','tier'=>'budget','best'=>'High-volume, latency-sensitive tasks such as classification, extraction and routing','context'=>'1M tokens','in'=>0.10,'out'=>0.50,'note'=>'Listed as "from" these prices.'],
    ['provider'=>'OpenAI','name'=>'GPT-6 Astra','id'=>'gpt-6-astra','tier'=>'flagship','best'=>'Most capable model for the most demanding work','context'=>'1.05M tokens','in'=>10,'out'=>50,'note'=>''],
    ['provider'=>'OpenAI','name'=>'GPT-6.1 Sol','id'=>'gpt-6.1-sol','tier'=>'balanced','best'=>'Near-flagship performance for complex work at lower cost','context'=>'1.05M tokens','in'=>2,'out'=>10,'note'=>''],
    ['provider'=>'OpenAI','name'=>'GPT-6.1 Terra','id'=>'gpt-6.1-terra','tier'=>'fast','best'=>'Fast, efficient model for visual reasoning, precise computer use and natural writing','context'=>'1.05M tokens','in'=>1,'out'=>5,'note'=>''],
    ['provider'=>'OpenAI','name'=>'GPT-6 Luna','id'=>'gpt-6-luna','tier'=>'budget','best'=>'Most efficient model for focused, high-volume tasks','context'=>'1.05M tokens','in'=>0.10,'out'=>0.50,'note'=>''],
    ['provider'=>'Google','name'=>'Gemini 4 Argon','id'=>'gemini-4-argon','tier'=>'flagship','best'=>'Flagship reasoning model','context'=>'1M tokens','in'=>2,'out'=>10,'note'=>'Introductory price until 30 Nov 2026; list price rises to $4 / $20 from 1 Dec 2026.'],
    ['provider'=>'Google','name'=>'Gemini 3.8 Flash','id'=>'gemini-3.8-flash','tier'=>'balanced','best'=>'Most capable Flash model for long-running coding, autonomous agents and complex business workflows','context'=>'See provider','in'=>0.75,'out'=>3.75,'note'=>'Introductory price until 31 Dec 2026; rises to $1.50 / $7.50 from 1 Jan 2027.'],
    ['provider'=>'Google','name'=>'Gemini 3.5 Flash-Lite','id'=>'gemini-3.5-flash-lite','tier'=>'budget','best'=>'Fastest and most cost-effective 3.5 model for high-volume execution','context'=>'See provider','in'=>0.30,'out'=>2.50,'note'=>''],
  ],
];
