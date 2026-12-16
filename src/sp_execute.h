#ifndef SP_EXECUTE_H
#define SP_EXECUTE_H

int hook_execute(void);
bool sp_need_execute_ex(void);
void hook_execute_ex(void);
zend_string *get_eval_filename(const char *const filename);

#endif /* SP_EXECUTE_H */
