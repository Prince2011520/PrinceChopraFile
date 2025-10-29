<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Comment</title>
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
                                Thank You For Joining US!
                            </td>
                        </tr>
    
                        <!-- Body -->
                        <tr>
                            <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                            Hi, {{$name}} <br>
                            Welcome! to our Blog Platform, where you can give and recive latest information via blogs of different kinds,{{$name}},
                            <br><br>
                            Hope, You remain the active member of the community for latest Updates and Features      
                            </td>
                        </tr>
    
                        <!-- Call to action Button -->
                        <tr>
                            <td style="padding: 0px 40px 0px 40px; text-align: center;">
                                <!-- CTA Button -->
                                <table cellspacing="0" cellpadding="0" style="margin: auto;">
                                    <tr>
                                        <td align="center" style="background-color: #209fd1; padding: 10px 20px; border-radius: 5px;">
                                            <a href="{{url('/post')}}"  style="color: #ffffff; text-decoration: none; font-weight: bold;">See Post</a>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                                Have questions about us? We'd love to help! just hit us on {{Config::get('mail.from.address');}}.                                          
                                <p>Best Regards</p>
                                <div>Pranshu</div>
                                <p>Blog App</p>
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