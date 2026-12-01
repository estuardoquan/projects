/**
 * crypto-js has been deprecated, how ever the builtin browser crypto;
 * does not seem to be supported on safari, and other browsers (i.e IE)
 * Most likely will have to provide Base64 encoding and other methods as well.
 */
import crypto from 'crypto-js';

export function encode_sha256(str: string): string {
	return crypto
		.SHA256(str)
		.toString(crypto.enc.Base64)
		.replace(/\+/g, '-')
		.replace(/\//g, '_')
		.replace(/=/g, '');

	// return crypto.subtle.digest('SHA-256', str).then(function (hash) {
	// 	return hex(hash);
	// });
}

export function strgen(len: number): string {
	let str: string = String();
	let ascii: number;

	for (let i = 0; i < len; i++) {
		ascii = Math.floor(Math.random() * 25 + 97);
		str += String.fromCharCode(ascii);
	}

	return str;
}

export function add(a: number, b: number): number {
	return Number(a + b);
}

export function sub(a: number, b: number): number {
	return Number(a - b);
}

export const currencyFormatter = new Intl.NumberFormat('en-US', {
	style: 'currency',
	currency: 'GTQ',
	minimumFractionDigits: 2,
});
