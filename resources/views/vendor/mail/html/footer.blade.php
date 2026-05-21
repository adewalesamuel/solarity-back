<tr>
<td>
<table class="footer" cellpadding="0" cellspacing="0" role="presentation" style="width: 100%">
<tr>
    <td style="background-color: #FFD712; box-sizing: border-box; padding: 20px; 0">
        <p style="box-sizing: border-box; color: black; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; position: relative; font-size: 16px; line-height: 1.5em; margin-top: 0; text-align: center">
            La Team Solarity France est à votre disposition par email contact@solarity-france.fr
        </p>
        <strong style="box-sizing: border-box; color: black; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; position: relative; font-size: 16px; line-height: 1.5em; margin-top: 0; text-align: center">
            La Team Solarity France
        </strong>
    </td>
</tr>
<tr>
    <td style="box-sizing: border-box; text-align:center; padding-top: 30px;">
        <a style="box-sizing: border-box; display: inline-block; margin: 0 3px" href="https://www.facebook.com/Solarity.France"
        target="_blank" rel="noopener">
            <img src="{{asset('images/facebook-icon.png')}}" alt="facebook" style="box-sizing" />
        </a>
        <a style="box-sizing: border-box; display: inline-block; margin: 0 3px" href="https://www.linkedin.com/company/solarity-france"
        target="_blank" rel="noopener">
            <img src="{{asset('images/linkedin-icon.png')}}" alt="facebook" style="box-sizing" />
        </a>
        <a style="box-sizing: border-box; display: inline-block; margin: 0 3px" href="https://www.instagram.com/solarity_france/"
        target="_blank" rel="noopener">
            <img src="{{asset('images/instagram-icon.png')}}" alt="facebook" style="box-sizing" />
        </a>
        <a style="box-sizing: border-box; display: inline-block; margin: 0 3px" href="https://www.youtube.com/@Solarity-France"
        target="_blank" rel="noopener">
            <img src="{{asset('images/youtube-icon.png')}}" alt="facebook" style="box-sizing" />
        </a>
    </td>
</tr>
<tr>
<td class="content-cell" align="center">
{{ Illuminate\Mail\Markdown::parse($slot) }}
</td>
</tr>
</table>
</td>
</tr>
