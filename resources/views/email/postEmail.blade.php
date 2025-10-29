<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Email Template</title>
</head>
<body>
    <body style="font-family: 'Poppins', Arial, sans-serif">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td align="center" style="padding: 20px;">
                    <table class="content" width="600" border="0" cellspacing="0" cellpadding="0" style="border-collapse: collapse; border: 1px solid #cccccc;">
                        <!-- Header -->
                        <tr>
                            <td class="header" style="background-color: #345C72; padding: 40px; text-align: center; color: white; font-size: 24px;">
                            Thanks for Using our Platform 
                            </td>
                        </tr>
    
                        <!-- Body -->
                        <tr>
                            <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                            Hi, {{$name}} <br>
                            We are thrilled to announce that a brand-new post has just been published on our platform!
                            <br><br>
                            We believe this post will provide valuable insights and spark other's curiosity. Whether they're looking to stay updated with the latest trends, gain new knowledge, or simply enjoy a good read, this post has something for everyone.          
                            </td>
                        </tr>
    
                        <!-- Call to action Button -->
                        <tr>
                            <td style="padding: 0px 40px 0px 40px; text-align: center;">
                                <!-- CTA Button -->
                                <table cellspacing="0" cellpadding="0" style="margin: auto;">
                                    <tr>
                                        <td align="center" style="background-color: #209fd1; padding: 10px 20px; border-radius: 5px;">
                                            <a href="{{url('/post')}}/{{$id}}"  style="color: #ffffff; text-decoration: none; font-weight: bold;">See Post</a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                                <p>Best Regards</p>
                                <p>Pranshu</p>
                                <p>Blog App</p>
                                If you have any questions or need assistance, our support team is here to help. Feel free to reach out to us at {{Config::get('mail.from.address');}}.                                          
                            </td>
                            
                        </tr>
                        <!-- Footer -->
                        <tr>
                            <td class="footer" style="background-color: #333333; padding: 40px; text-align: center; color: white; font-size: 14px;">
                            Copyright &copy; 2024 | Pranshu Sharma
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</body>
</html>