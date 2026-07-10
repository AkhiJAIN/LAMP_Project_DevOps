resource "aws_instance" "lamp_server" {
ami = var.ami_id
instance_type = var.instance_type
key_name = aws_key_pair.deployer.key_name
security_groups = [aws_security_group.lamp_sg.name]
tags = {
Name="LAMP-Server"
}
}

resource "aws_key_pair" "deployer" {
  key_name   = "my-pub"
  public_key = file("awspub.key.pub")
}