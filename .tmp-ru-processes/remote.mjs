import SftpClient from 'ssh2-sftp-client';
import {ftpEnv} from '../gulp/config/ftp.js';
import fs from 'node:fs/promises';
import os from 'node:os';
import path from 'node:path';
export const remote=ftpEnv.FTP_REMOTE_PATH.replace(/\/$/,'');
export async function connect(){for(let i=0;i<3;i++){const s=new SftpClient();try{await s.connect({host:ftpEnv.FTP_HOST,port:Number(ftpEnv.FTP_PORT)||22,username:ftpEnv.FTP_USER,password:ftpEnv.FTP_PASSWORD,readyTimeout:30000});return s;}catch(e){await s.end().catch(()=>{});if(i===2)throw e;}}}
export async function php(s,code){return new Promise((resolve,reject)=>{s.client.exec('/opt/php/8.3/bin/php',(err,stream)=>{if(err)return reject(err);let out='',error='';stream.setEncoding('utf8');stream.stderr.setEncoding('utf8');stream.on('data',d=>out+=d);stream.stderr.on('data',d=>error+=d);stream.on('close',c=>c?reject(Error(error+out)):resolve(out));stream.end('<?php require "/var/www/u3479389/data/www/dev.ntronica.com/wp-load.php";\n'+code);});});}

