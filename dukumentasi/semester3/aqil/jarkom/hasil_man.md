> man dhcp
DHCP management.
'dhcp show on dhcp_srv_addr using debugger_addr' - show DHCP options on dhcp server.
'dhcp option dns dns_addr [dns_addr2] on dhcp_srv_addr using debugger_addr' - make the DHCP server auto designate dns servers.
'dhcp option prefix naddr_prefix on dhcp_srv_addr using debugger_addr' - make the DHCP server auto assign network addresses with specific prefix.
'dhcp option [un]bind hwaddr [as nwaddr] on dhcp_srv_addr using debugger_addr' - make the DHCP server assign a specific network address based on hardware address.
'dhcp option lease seconds on dhcp_srv_addr using debugger_addr' - set the lease duration (in seconds) for DHCP-assigned options. 0 = indefinite.
'dhcp option clear dns|prefix|binds|lease on dhcp_srv_addr using debugger_addr' - clear a specific set of options on the DHCP server.

e.g.: 'dhcp show on @mydhcp using @mydebug'
e.g.: 'dhcp option dns @mydns on @mydhcp using @mydebug'
e.g.: 'dhcp option prefix @net1/ on @mydhcp using 456
e.g.: 'dhcp option bind 1234 as @fixed on @dhcp using 456
e.g.: 'dhcp option unbind 1234 on @dhcp using 456
e.g.: 'dhcp option lease 180 on @dhcp using 456
e.g.: 'dhcp option clear binds on @dhcp using 456
.........................................................................................................................
> man vlan
manage virtual local area networks.
'vlan show on msw_addr using debugger_addr' - show virtual lan setup on the managed switch.
'vlan tag portid [portid ...] with #tag [#tag ...] on msw_addr using debugger_addr' - tag a vlan ID to port(s) on the managed switch.
'vlan untag portid [portid ...] [with #tag] on msw_addr using debugger_addr' - untag a vlan ID from port(s) on the managed switch.
'vlan clear on msw_addr using debugger_addr' - clear vlan configuration on the managed switch.

e.g.: 'vlan show on @mysw1 using @mydebug'
e.g.: 'vlan tag port1 with #vlan1 on @mysw'
e.g.: 'vlan tag port1 port2 with #vlan2 on @mysw'
e.g.: 'vlan tag port3 with #vlan1 #vlan2 on @mysw'
e.g.: 'vlan tag port3.10 with #vsub1'
e.g.: 'vlan untag port2 with #vlan2 on @mysw'
e.g.: 'vlan untag port2 port1 on @mysw'
e.g.: 'vlan clear on @mysw'
.........................................................................................................................
> man route
manage routes on routers.
'route show on router_addr using debugger_addr' - show routes and their number.
'route default [via port_id] [drop] on router_addr using debugger_addr' - set a default route.
'route add [dst_addr] [traffic traffic_type] [from port_id:src_addr] via port_id on router_addr using debugger_addr' - append route.
'route remove #num on router_addr using debugger_addr' - remove route by number.
'route clear on router_addr using debugger_addr' - clear all routes.
'route enable/drop broadcast on router_addr using debugger_addr' - forward/drop all broadcast requests.

e.g.: route show on 123 using 456
e.g.: route default via port0 on 123 using 456
e.g.: route default drop on 123 using 456
e.g.: route add @abc via port1 on 123 using 456
e.g.: route add @abc traffic tcp/80 via port2 on 123 using 456
e.g.: route add traffic udp/5060 from @voip via port2 on 123 using 456
e.g.: route add traffic udp/67 from port1 via port2 on 123 using 456
e.g.: route add from port1:98712 via port2 on 123 using 456
e.g.: route remove #0 on 123 using 456
e.g.: route remove #2 #3 #5 on 123 using 456
e.g.: route clear on 123 using 456
e.g.: route enable broadcast on 123 using 456
.........................................................................................................................
> man net
manage network configuration on devices/users.
'net show on target_addr using debugger_addr - show network configuration on device/user.
'net addr help - show network address configuration help.
'net dns help - show network dns configuration help.
'net dhcp help - show network dhcp configuration help.
'net port help - show network ports configuration help.
'net timeout help - show network timeout configuration help.

e.g.: net show on 123 using 456
e.g.: net address set @235-013 on 123 using 456
e.g.: net addr set @debug1 on 123 using 456
e.g.: net a set @mybox on 123 using 456
e.g.: net addr clear on 456
e.g.: net dns set 789 on 123 using 456
e.g.: net dns clear on 456
e.g.: net dhcp periodic on 456
e.g.: net dhcp request on 456
e.g.: net dhcp request on broadcast
e.g.: net dhcp period set 180 on 456
e.g.: net timeout request set 4.2 on 123 using 456
